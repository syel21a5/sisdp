<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CadPessoa;

class PessoaController extends Controller
{
    /**
     * Busca pessoas no banco de dados com base em um termo de pesquisa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $term = $request->input('term');

        if (empty($term)) {
            return response()->json([]);
        }

        // Limpa o termo se for busca por CPF (remove pontos e traços)
        $cleanTerm = preg_replace('/[^\d]/', '', $term);
        $stopwords = ['de', 'da', 'do', 'das', 'dos', 'e', 'em', 'no', 'na', 'nos', 'nas', 'a', 'o', 'as', 'os'];

        // Usa Query Builder com nome de tabela compatível com HostGator (case-sensitive)
        $query = DB::table('cadpessoa');

        // Se o termo limpo tiver números, tenta buscar por CPF ou RG primeiro
        if (!empty($cleanTerm) && strlen($cleanTerm) >= 3) {
            $query->where(function ($q) use ($term, $cleanTerm) {
                if (strlen($cleanTerm) === 11) {
                    $cpfFmt = substr($cleanTerm, 0, 3) . '.' . substr($cleanTerm, 3, 3) . '.' . substr($cleanTerm, 6, 3) . '-' . substr($cleanTerm, 9, 2);
                    $q->where('CPF', 'LIKE', '%' . $cpfFmt . '%')
                      ->orWhereRaw("REGEXP_REPLACE(CPF, '[^0-9]', '') = ?", [$cleanTerm]);
                } else {
                    $q->whereRaw("REGEXP_REPLACE(CPF, '[^0-9]', '') LIKE ?", ['%' . $cleanTerm . '%'])
                      ->orWhereRaw("REGEXP_REPLACE(RG, '[^0-9]', '') LIKE ?", ['%' . $cleanTerm . '%']);
                }

                $q->orWhere('CPF', 'LIKE', '%' . $term . '%')
                  ->orWhere('RG', 'LIKE', '%' . $term . '%')
                  ->orWhere('Nome', 'LIKE', '%' . $term . '%')
                  ->orWhere('Alcunha', 'LIKE', '%' . $term . '%');
            });
        } else {
            // Remove caracteres especiais que quebram o BOOLEAN MODE do MySQL (+ - < > ( ) ~ * " @)
            $cleanFulltextTerm = preg_replace('/[+\-><\(\)~*\"@]/u', ' ', $term);
            $words = preg_split('/\s+/', trim($cleanFulltextTerm), -1, PREG_SPLIT_NO_EMPTY);
            $searchParts = [];
            $contentWords = [];

            foreach ($words as $word) {
                $wordClean = trim($word, ".,;:!?/'\"\\-_");
                $wordLower = mb_strtolower($wordClean);
                if (mb_strlen($wordClean) >= 2 && !in_array($wordLower, $stopwords)) {
                    $searchParts[] = '+' . $wordClean . '*';
                    $contentWords[] = $wordClean;
                }
            }

            if (!empty($searchParts)) {
                $query->whereRaw("MATCH(Nome, Alcunha) AGAINST(? IN BOOLEAN MODE)", [implode(' ', $searchParts)]);
            } else {
                // Fallback seguro usando LIKE se as palavras forem curtas ou pontuações
                $query->where(function($q) use ($term) {
                    $q->where('Nome', 'LIKE', '%' . $term . '%')
                      ->orWhere('Alcunha', 'LIKE', '%' . $term . '%');
                });
            }
        }

        try {
            $pessoas = $query->select('IdCad as id', 'Nome as nome', 'CPF as cpf', 'Mae as mae', 'Nascimento as nascimento', 'RG as rg', 'Alcunha as alcunha')
                ->limit(15)
                ->get();
        } catch (\Throwable $e) {
            // Se o MATCH AGAINST falhar por qualquer inconsistência do MySQL, faz fallback limpo com LIKE
            $pessoas = DB::table('cadpessoa')
                ->where('Nome', 'LIKE', '%' . $term . '%')
                ->orWhere('Alcunha', 'LIKE', '%' . $term . '%')
                ->select('IdCad as id', 'Nome as nome', 'CPF as cpf', 'Mae as mae', 'Nascimento as nascimento', 'RG as rg', 'Alcunha as alcunha')
                ->limit(15)
                ->get();
        }

        // Se a busca FULLTEXT (ou CPF/RG) não retornar nada, tenta fallback refinado por cada palavra significativa
        if ($pessoas->isEmpty() && !empty($term)) {
            $words = preg_split('/\s+/', trim($term), -1, PREG_SPLIT_NO_EMPTY);
            $contentWords = array_values(array_filter($words, fn($w) => !in_array(mb_strtolower($w), $stopwords) && mb_strlen($w) >= 2));

            $fallbackQuery = DB::table('cadpessoa');
            if (!empty($contentWords)) {
                foreach ($contentWords as $cw) {
                    $fallbackQuery->where(function($q) use ($cw) {
                        $q->where('Nome', 'LIKE', '%' . $cw . '%')
                          ->orWhere('Alcunha', 'LIKE', '%' . $cw . '%');
                    });
                }
            } else {
                $fallbackQuery->where(function($q) use ($term) {
                    $q->where('Nome', 'LIKE', '%' . $term . '%')
                      ->orWhere('Alcunha', 'LIKE', '%' . $term . '%');
                });
            }

            $pessoas = $fallbackQuery->select('IdCad as id', 'Nome as nome', 'CPF as cpf', 'Mae as mae', 'Nascimento as nascimento', 'RG as rg', 'Alcunha as alcunha')
                ->limit(15)
                ->get();
        }

        return response()->json($pessoas);
    }

    /**
     * Cria uma nova pessoa no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:100', // Adjusted to match DB limit
            'alcunha' => 'nullable|string|max:100', // Adjusted to match DB limit
            'nascimento' => 'nullable|date',
        ]);

        try {
            // Map inputs to DB columns (TitleCase)
            $dbData = [
                'Nome' => $validatedData['nome'],
                'Alcunha' => $validatedData['alcunha'] ?? null,
                'Nascimento' => $validatedData['nascimento'] ?? null,
                // Add default values/other fields if necessary
                'created_at' => now(),
                'updated_at' => now()
            ];

            $pessoa = CadPessoa::create($dbData);

            // Return with lowercase keys if your frontend expects them, or just the model
            return response()->json($pessoa, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao salvar a pessoa: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Busca pessoas usando IA (Fuzzy Search Python) para encontrar termos parecidos
     * previnindo duplicidade de nomes digitados errados.
     */
    public function searchFuzzy(Request $request)
    {
        $term = $request->input('term');
        if (empty($term)) {
            return response()->json([]);
        }

        $scriptPath = base_path('scripts/python/busca_fuzzy.py');
        $pythonCmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'python' : 'python3';
        $command = escapeshellcmd($pythonCmd) . " " . escapeshellarg($scriptPath) . " " . escapeshellarg($term) . " 2>&1";
        
        $output = \shell_exec($command);
        $jsonStartPos = strpos($output, '{');
        $result = $jsonStartPos !== false ? json_decode(substr($output, $jsonStartPos), true) : null;

        if ($result && isset($result['success']) && $result['success']) {
            return response()->json($result['matches']);
        }
        
        \Illuminate\Support\Facades\Log::error("Erro Python Fuzzy Search: " . $output);
        return response()->json([]);
    }

    /**
     * Retorna os dados completos de uma pessoa pelo IdCad (usado para montar
     * o documento de oitiva/depoimento de um envolvido específico).
     */
    public function porId($id)
    {
        $pessoa = DB::table('cadpessoa')->where('IdCad', $id)->first();
        if (!$pessoa) {
            return response()->json(['success' => false, 'message' => 'Pessoa não encontrada'], 404);
        }
        return response()->json(['success' => true, 'data' => $pessoa]);
    }
}
