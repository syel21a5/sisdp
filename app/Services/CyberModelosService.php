<?php

namespace App\Services;

use ZipArchive;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CyberModelosService
{
    // Caminho portavel: usa o proprio projeto, nao um diretorio fixo de ambiente.
    // (Estava hardcoded para /www/wwwroot/sisdepol.syel.com.br e quebraria no sisdp.)
    protected static $basePath = null;

    protected static function basePath(): string
    {
        return self::$basePath ?: self::$basePath = storage_path('app/modelos/OficiosModelos');
    }

    /**
     * Retorna o catálogo base de peças e POPs com metadados
     */
    public static function getCatalogoBase()
    {
        return [
            // ==========================================
            // 1. MANUAIS & POPS DA DPCRICI (PDF)
            // ==========================================
            [
                'slug' => 'pop_01_recuperacao_instagram',
                'titulo' => 'POP 01 - Recuperação de Conta do Instagram',
                'categoria' => 'Manuais & POPs DPCRICI',
                'subcategoria' => 'Redes Sociais',
                'tipo' => 'pdf',
                'arquivo' => 'POP - CURSO DE INVESTIGACAO/POP 01 DPCRICI___Recuperacao INSTAGRAM.pdf',
                'badge' => 'POP DPCRICI',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-file-earmark-pdf-fill text-danger',
                'descricao' => 'Passo a passo operacional para investigação e recuperação de contas invadidas no Instagram.'
            ],
            [
                'slug' => 'pop_02_investigacao_whatsapp',
                'titulo' => 'POP 02 - Investigação de Fraudes no WhatsApp',
                'categoria' => 'Manuais & POPs DPCRICI',
                'subcategoria' => 'Mensageiros',
                'tipo' => 'pdf',
                'arquivo' => 'POP - CURSO DE INVESTIGACAO/POP_02_DPCRICI___Investigacao_Whatsapp.pdf',
                'badge' => 'POP DPCRICI',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-file-earmark-pdf-fill text-danger',
                'descricao' => 'Metodologia para quebra, preservação e identificação de clonagem e estelionato via WhatsApp.'
            ],
            [
                'slug' => 'pop_03_crimes_honra_internet',
                'titulo' => 'POP 03 - Crimes Contra a Honra na Internet',
                'categoria' => 'Manuais & POPs DPCRICI',
                'subcategoria' => 'Honra / Cibernéticos',
                'tipo' => 'pdf',
                'arquivo' => 'POP - CURSO DE INVESTIGACAO/POP_03_DPCRICI___CRIME_CONTRA_A_HONRA_PRATICADO_PELA_INTERNET.pdf',
                'badge' => 'POP DPCRICI',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-file-earmark-pdf-fill text-danger',
                'descricao' => 'Procedimento de coleta de evidências, ata notarial/preservação e rastreamento de autoria de difamação/calúnia.'
            ],
            [
                'slug' => 'pop_04_perfil_falso_redes_sociais',
                'titulo' => 'POP 04 - Investigação de Perfis Falsos (Fakes)',
                'categoria' => 'Manuais & POPs DPCRICI',
                'subcategoria' => 'Redes Sociais',
                'tipo' => 'pdf',
                'arquivo' => 'POP - CURSO DE INVESTIGACAO/POP_04_DPCRICI___Perfil_Falso_Redes_Sociais.pdf',
                'badge' => 'POP DPCRICI',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-file-earmark-pdf-fill text-danger',
                'descricao' => 'Cruzamento de logs, endereços IP, portas de conexão e dados cadastrais de perfis fakes.'
            ],
            [
                'slug' => 'pop_05_obtencao_dados_bancarios',
                'titulo' => 'POP 05 - Obtenção de Dados Bancários e Financeiros',
                'categoria' => 'Manuais & POPs DPCRICI',
                'subcategoria' => 'Setor Bancário / PIX',
                'tipo' => 'pdf',
                'arquivo' => 'POP - CURSO DE INVESTIGACAO/POP_05_DPCRICI___Obtencao_de_Dados_Bancarios.pdf',
                'badge' => 'POP DPCRICI',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-file-earmark-pdf-fill text-danger',
                'descricao' => 'Fluxos e canais de comunicação com Banco Central (DICT/CCS), Bancos Tradicionais e FinTechs.'
            ],

            // ==========================================
            // 2. EMERGENCIAIS INTERNACIONAIS (PDF)
            // ==========================================
            [
                'slug' => 'emergencial_google',
                'titulo' => 'Google Emergency Disclosure Request (Internacional)',
                'categoria' => 'Emergenciais Internacionais',
                'subcategoria' => 'Google / Urgência',
                'tipo' => 'pdf',
                'arquivo' => 'Emergenciais/Google_Emergency_Disclosure_Request_NEW_Domestic_International.pdf',
                'badge' => 'Emergencial',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-shield-exclamation text-danger',
                'descricao' => 'Formulário oficial internacional para risco iminente de morte ou lesão corporal grave (resposta rápida Google).'
            ],
            [
                'slug' => 'emergencial_apple',
                'titulo' => 'Apple Emergency Request (Internacional)',
                'categoria' => 'Emergenciais Internacionais',
                'subcategoria' => 'Apple / Urgência',
                'tipo' => 'pdf',
                'arquivo' => 'Emergenciais/Formulario de Emergencia _ Apple.pdf',
                'badge' => 'Emergencial',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-shield-exclamation text-danger',
                'descricao' => 'Formulário oficial da Apple para quebra/preservação emergencial em casos de risco iminente.'
            ],

            // ==========================================
            // 3. OFÍCIOS ADMINISTRATIVOS A BIG TECHS E APPS (WORD)
            // ==========================================
            [
                'slug' => 'oficio_uber_gps',
                'titulo' => 'Ofício UBER - Dados Cadastrais por Coordenada Geográfica',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Transporte / GPS',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/025_Dados_Cadastrais_UBER_Por_Coordenada_Geografica.docx',
                'badge' => 'Uber GPS',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-geo-alt-fill text-warning',
                'descricao' => 'Requisita corridas, motoristas e passageiros que embarcaram ou desembarcaram em determinado raio geográfico.'
            ],
            [
                'slug' => 'oficio_uber_perfil',
                'titulo' => 'Ofício UBER - Dados Cadastrais e Histórico de Corridas',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Transporte / Perfil',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/026_Dados_Cadastrais_UBER.docx',
                'badge' => 'Uber Perfil',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-car-front-fill text-warning',
                'descricao' => 'Requisita dados do usuário/motorista, cartões cadastrados, histórico de viagens e rotas.'
            ],
            [
                'slug' => 'oficio_99_pop',
                'titulo' => 'Ofício 99 POP - Dados Cadastrais e Corridas',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Transporte / Delivery',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/007_Dados_Cadastrais_99_POP.docx',
                'badge' => '99 POP',
                'badge_class' => 'bg-warning-subtle text-warning border border-warning-subtle',
                'icone' => 'bi-car-front-fill text-warning',
                'descricao' => 'Requisita viagens, cadastros de passageiros e motoristas no aplicativo 99.'
            ],
            [
                'slug' => 'oficio_indriver',
                'titulo' => 'Ofício InDriver - Dados Cadastrais e Corridas',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Transporte / Delivery',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/018_Dados_Cadastrais_INDRIVER.docx',
                'badge' => 'InDriver',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-car-front-fill text-success',
                'descricao' => 'Requisita dados de usuários e viagens no InDriver.'
            ],
            [
                'slug' => 'oficio_ifood',
                'titulo' => 'Ofício iFood - Dados Cadastrais, Entregas e Cartões',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Delivery',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/017_Dados_Cadastrais_IFOOD.docx',
                'badge' => 'iFood',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-bag-check-fill text-danger',
                'descricao' => 'Requisita dados cadastrais de pedidos, endereços de entrega, cartões de crédito e entregadores.'
            ],
            [
                'slug' => 'oficio_rappi',
                'titulo' => 'Ofício Rappi - Dados Cadastrais e Entregas',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Delivery',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/022_Dados_Cadastrais_RAPPI.docx',
                'badge' => 'Rappi',
                'badge_class' => 'bg-warning-subtle text-warning border border-warning-subtle',
                'icone' => 'bi-bag-check-fill text-warning',
                'descricao' => 'Requisita dados de usuários, cartões e histórico de entregas na plataforma Rappi.'
            ],
            [
                'slug' => 'oficio_apple_email',
                'titulo' => 'Ofício APPLE - Dados Cadastrais por E-mail / Apple ID',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Apple / Nuvem',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/008_Dados_Cadastrais_APPLE_por_Email.docx',
                'badge' => 'Apple ID',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-apple text-white',
                'descricao' => 'Requisita dados de Apple ID, logs de acesso, e-mails de recuperação e dispositivos vinculados.'
            ],
            [
                'slug' => 'oficio_apple_imei',
                'titulo' => 'Ofício APPLE - Dados Cadastrais por IMEI / Número de Série',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Apple / Aparelho',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/009_Dados_Cadastrais_APPLE_por_IMEI.docx',
                'badge' => 'Apple IMEI',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-apple text-white',
                'descricao' => 'Requisita conta Apple ID ativada no aparelho pelo número de IMEI ou Serial Number.'
            ],
            [
                'slug' => 'oficio_apple_preservacao',
                'titulo' => 'Ofício APPLE - Preservação Cautelar de Dados',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Apple / Preservação',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/030_Preservacao_APPLE.docx',
                'badge' => 'Apple Preservação',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-lock-fill text-info',
                'descricao' => 'Notifica a Apple para congelar e preservar backups e logs da conta investigada (Marco Civil Art. 13/15).'
            ],
            [
                'slug' => 'oficio_google_email',
                'titulo' => 'Ofício GOOGLE - Dados Cadastrais por E-mail (Gmail / Conta Google)',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Google / Gmail',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/015_Dados_Cadastrais_GOOGLE_por_Email.docx',
                'badge' => 'Google / Gmail',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-google text-primary',
                'descricao' => 'Requisita dados de cadastro, telefone vinculado, IPs de criação e serviços vinculados ao Gmail.'
            ],
            [
                'slug' => 'oficio_google_imei',
                'titulo' => 'Ofício GOOGLE - Dados Cadastrais por IMEI (Android)',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Google / Android',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/016_Dados_Cadastrais_GOOGLE_por_IMEI.docx',
                'badge' => 'Google IMEI',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-android2 text-success',
                'descricao' => 'Requisita contas Google que fizeram login no aparelho celular identificado pelo IMEI.'
            ],
            [
                'slug' => 'oficio_google_preservacao',
                'titulo' => 'Ofício GOOGLE - Preservação Cautelar de Dados',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Google / Preservação',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/031_Preservacao_GOOGLE.docx',
                'badge' => 'Google Preservação',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-lock-fill text-info',
                'descricao' => 'Notifica a Google Brasil para congelar registros de conexão, e-mails e localizações da conta.'
            ],
            [
                'slug' => 'oficio_google_street_view',
                'titulo' => 'Ofício GOOGLE - Imagens Não Borradas do Street View',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Google / Imagens',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/029_Imagem_Street_View_GOOGLE.docx',
                'badge' => 'Street View',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-camera-fill text-info',
                'descricao' => 'Requisita imagens originais sem desfoque de placas de veículos e fachadas capturadas pelo carro do Street View.'
            ],
            [
                'slug' => 'oficio_tiktok',
                'titulo' => 'Ofício TIKTOK - Dados Cadastrais, IPs e Preservação',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Redes Sociais',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/023_Dados_Cadastrais_Tik_Tok.docx',
                'badge' => 'TikTok',
                'badge_class' => 'bg-dark text-white border border-secondary',
                'icone' => 'bi-tiktok text-danger',
                'descricao' => 'Requisita dados do titular da conta TikTok, logs de IP, telefone e e-mail vinculados.'
            ],
            [
                'slug' => 'oficio_microsoft',
                'titulo' => 'Ofício MICROSOFT - Dados Cadastrais (Hotmail / Outlook)',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'E-mail / Nuvem',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/019_Dados_Cadastrais_Microsoft.docx',
                'badge' => 'Microsoft',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-windows text-info',
                'descricao' => 'Requisita dados de contas Outlook/Hotmail/OneDrive, IPs de acesso e logs telemáticos.'
            ],
            [
                'slug' => 'oficio_olx_perfil',
                'titulo' => 'Ofício OLX - Dados Cadastrais por Perfil / Anúncio Falso',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'E-Commerce / Golpes',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/021_Dados_Cadastrais_OLX_Por_perfil.docx',
                'badge' => 'OLX',
                'badge_class' => 'bg-purple-subtle text-purple border border-purple-subtle',
                'icone' => 'bi-shop text-warning',
                'descricao' => 'Requisita dados do anunciante fraudulento na OLX, telefone cadastrado, IP de publicação e anúncios ativos.'
            ],
            [
                'slug' => 'oficio_ecommerce_geral',
                'titulo' => 'Ofício E-COMMERCE - Plataformas de Comércio Eletrônico',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'E-Commerce',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/011_Dados_Cadastrais_E_COMMERCE.docx',
                'badge' => 'E-Commerce',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-cart-check-fill text-success',
                'descricao' => 'Requisita compras fraudulentas, cartões utilizados, dados do comprador e endereço de entrega.'
            ],
            [
                'slug' => 'oficio_transportadoras',
                'titulo' => 'Ofício TRANSPORTADORAS - Rastreamento de Encomendas e Cargas',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Logística',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/024_Dados_Cadastrais_TRANSPORTADORAS.docx',
                'badge' => 'Logística',
                'badge_class' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                'icone' => 'bi-truck text-info',
                'descricao' => 'Requisita dados de remetente, destinatário, endereço de entrega e comprovante de entrega assinado.'
            ],
            [
                'slug' => 'oficio_companhia_aerea',
                'titulo' => 'Ofício COMPANHIAS AÉREAS - Bilhetes e Lista de Passageiros',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Aviação',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/001_Companhia_Aerea.docx',
                'badge' => 'Companhia Aérea',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-airplane-fill text-info',
                'descricao' => 'Requisita dados de compra de passagens aéreas fraudulentas, check-in, assento e cartão utilizado.'
            ],
            [
                'slug' => 'oficio_hospedes',
                'titulo' => 'Ofício HOTÉIS - Sistema Nacional de Registro de Hóspedes',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Hotéis',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/033_Sistema_Nacional_de_Registro_de_Hospedes.docx',
                'badge' => 'Hotéis',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-building text-warning',
                'descricao' => 'Requisita fichas de hóspedes, acompanhantes, datas de entrada/saída e veículos registrados no hotel.'
            ],
            [
                'slug' => 'oficio_farmacias',
                'titulo' => 'Ofício REDES DE FARMÁCIAS - Compras e Prescrições',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Comércio',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/014_Dados_Cadastrais_FARMACIAS.docx',
                'badge' => 'Farmácias',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-capsule text-danger',
                'descricao' => 'Requisita histórico de compras com CPF, receitas médicas e imagens de câmeras de segurança.'
            ],
            [
                'slug' => 'oficio_neoenergia',
                'titulo' => 'Ofício NEOENERGIA PERNAMBUCO - Titularidade de Unidade Consumidora',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Concessionária',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/020_Dados_Cadastrais_NEOENERGIA_PERNAMBUCO.docx',
                'badge' => 'Neoenergia',
                'badge_class' => 'bg-warning-subtle text-warning border border-warning-subtle',
                'icone' => 'bi-lightning-charge-fill text-warning',
                'descricao' => 'Requisita dados cadastrais de titular de conta de luz vinculada ao imóvel investigado.'
            ],
            [
                'slug' => 'oficio_recuperar_instagram',
                'titulo' => 'Ofício META - Restauração / Recuperação de Perfil de Vítima',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Instagram / Vítima',
                'tipo' => 'docx',
                'arquivo' => 'Meta/002_OFICIO_RECUPERAR_perfil.docx',
                'badge' => 'Recuperar Conta',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-person-check-fill text-success',
                'descricao' => 'Ofício solicitando à Meta que restabeleça o acesso da vítima ao perfil hackeado/sequestrado.'
            ],
            [
                'slug' => 'oficio_excluir_perfil_falso',
                'titulo' => 'Ofício META - Exclusão de Perfil Falso / Fake',
                'categoria' => 'Big Techs & Apps',
                'subcategoria' => 'Instagram / Fake',
                'tipo' => 'docx',
                'arquivo' => 'Meta/001_OFICIO_Excluir_Perfil_Falso.docx',
                'badge' => 'Excluir Fake',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-person-x-fill text-danger',
                'descricao' => 'Ofício solicitando a remoção imediata de perfil fake utilizado para difamação ou golpes.'
            ],

            // ==========================================
            // 4. REPRESENTAÇÕES JUDICIAIS AO JUIZ (WORD)
            // ==========================================
            [
                'slug' => 'representacao_meta',
                'titulo' => 'Representação Judicial - Quebra de Sigilo Telemático (Meta / Instagram / Facebook)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Sigilo Telemático',
                'tipo' => 'docx',
                'arquivo' => 'Representação/006_Representacao_Meta_Facebook_Instagram.docx',
                'badge' => 'Judicial / Meta',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-file-earmark-medical-fill text-danger',
                'descricao' => 'Peça formal dirigida ao Juiz de Direito fundamentando a quebra de sigilo telemático e histórico de mensagens.'
            ],
            [
                'slug' => 'representacao_whatsapp',
                'titulo' => 'Representação Judicial - Quebra de Sigilo Telemático (WhatsApp LLC)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Sigilo Telemático',
                'tipo' => 'docx',
                'arquivo' => 'Representação/011_Representacao_Whatsapp.docx',
                'badge' => 'Judicial / WhatsApp',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-file-earmark-medical-fill text-success',
                'descricao' => 'Representação cautelar ao Poder Judiciário requerendo a quebra e interceptação telemática no WhatsApp.'
            ],
            [
                'slug' => 'representacao_google',
                'titulo' => 'Representação Judicial - Quebra de Sigilo Telemático (Google)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Sigilo Telemático',
                'tipo' => 'docx',
                'arquivo' => 'Representação/004_Representacao_Google.docx',
                'badge' => 'Judicial / Google',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-file-earmark-medical-fill text-primary',
                'descricao' => 'Representação cautelar para quebra de sigilo de Gmail, histórico de localizações e arquivos do Drive.'
            ],
            [
                'slug' => 'representacao_apple',
                'titulo' => 'Representação Judicial - Quebra de Sigilo Telemático (Apple)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Sigilo Telemático',
                'tipo' => 'docx',
                'arquivo' => 'Representação/002_Representacao_Apple.docx',
                'badge' => 'Judicial / Apple',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-file-earmark-medical-fill text-light',
                'descricao' => 'Representação ao Juiz para quebra de dados da conta Apple ID, iCloud e logs de backup.'
            ],
            [
                'slug' => 'representacao_extrato_reverso',
                'titulo' => 'Representação Judicial - Extrato Reverso e Quebra Bancária',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Bancário / PIX',
                'tipo' => 'docx',
                'arquivo' => 'Representação/003_Representacao_Extrato_Reverso.docx',
                'badge' => 'Extrato Reverso',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-cash-coin text-success',
                'descricao' => 'Representação para rastreamento reverso de proventos do crime nas contas de passagem de laranjas.'
            ],
            [
                'slug' => 'representacao_quebra_erbs',
                'titulo' => 'Representação Judicial - Quebra de Dados de ERBs (Estação Rádio Base)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Telefonia / ERBs',
                'tipo' => 'docx',
                'arquivo' => 'Representação/008_Representacao_Quebra_de_ERBs.docx',
                'badge' => 'ERBs / Telefonia',
                'badge_class' => 'bg-warning-subtle text-warning border border-warning-subtle',
                'icone' => 'bi-broadcast text-warning',
                'descricao' => 'Representação requerendo às operadoras a lista de terminais que se conectaram às antenas no local do crime.'
            ],
            [
                'slug' => 'representacao_interceptacao_telefonica',
                'titulo' => 'Representação Judicial - Interceptação Telefônica (Lei 9.296/96)',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Telefonia / Interceptação',
                'tipo' => 'docx',
                'arquivo' => 'Representação/005_Representacao_Interceptacao_Telefonica.docx',
                'badge' => 'Interceptação',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-telephone-forward-fill text-danger',
                'descricao' => 'Representação criminal fundamentada para escuta e interceptação de comunicações telefônicas.'
            ],
            [
                'slug' => 'representacao_uber',
                'titulo' => 'Representação Judicial - Quebra Telemática UBER',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Mobilidade',
                'tipo' => 'docx',
                'arquivo' => 'Representação/010_Representacao_Uber.docx',
                'badge' => 'Judicial / Uber',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-car-front-fill text-warning',
                'descricao' => 'Representação ao Juiz para ordem de fornecimento compulsório de dados de viagens na Uber.'
            ],
            [
                'slug' => 'representacao_fundamentacao_juridica',
                'titulo' => 'Banco de Teses e Fundamentação Jurídica para Peças Telemáticas',
                'categoria' => 'Representações Judiciais',
                'subcategoria' => 'Doutrina & Leis',
                'tipo' => 'docx',
                'arquivo' => 'Representação/012_Representacao_Fundamentacao_juridica.docx',
                'badge' => 'Banco de Teses',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle',
                'icone' => 'bi-journal-bookmark-fill text-info',
                'descricao' => 'Compilado doutrinário e jurisprudencial sobre o Marco Civil, Lei de Organizações Criminosas e Lei 12.830.'
            ],

            // ==========================================
            // 5. OFÍCIOS JUDICIAIS DE CUMPRIMENTO FORÇADO (WORD)
            // ==========================================
            [
                'slug' => 'oficio_judicial_meta',
                'titulo' => 'Ofício Judicial de Cumprimento - META (Instagram / Facebook)',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/039_Oficio_Judicial_Meta_Facebook_Instagram.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle',
                'icone' => 'bi-hammer text-danger',
                'descricao' => 'Ofício notificando a Meta para cumprir determinação judicial de quebra de sigilo com prazo fixado pelo Juiz.'
            ],
            [
                'slug' => 'oficio_judicial_whatsapp',
                'titulo' => 'Ofício Judicial de Cumprimento - WhatsApp LLC',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/043_Oficio_Judicial_Whatsapp.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-hammer text-success',
                'descricao' => 'Ofício encaminhando ordem judicial de quebra telemática ao WhatsApp sob pena de desobediência e multa.'
            ],
            [
                'slug' => 'oficio_judicial_google',
                'titulo' => 'Ofício Judicial de Cumprimento - GOOGLE Brasil',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/037_Oficio_Judicial_Google.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                'icone' => 'bi-hammer text-primary',
                'descricao' => 'Ofício encaminhando decisão judicial para abertura de e-mails e histórico à Google Brasil.'
            ],
            [
                'slug' => 'oficio_judicial_apple',
                'titulo' => 'Ofício Judicial de Cumprimento - APPLE Brasil',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/035_Oficio_Judicial_Apple.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-light-subtle text-light border border-light-subtle',
                'icone' => 'bi-hammer text-light',
                'descricao' => 'Ofício encaminhando mandado judicial de quebra telemática e extração de dados à Apple.'
            ],
            [
                'slug' => 'oficio_judicial_extrato_reverso',
                'titulo' => 'Ofício Judicial de Cumprimento - Extrato Reverso Bancário',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/036_Oficio_Judicial_Extrato_Reverso.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                'icone' => 'bi-hammer text-success',
                'descricao' => 'Ofício encaminhando decisão judicial aos bancos para quebra e extrato reverso de contas favorecidas.'
            ],
            [
                'slug' => 'oficio_judicial_uber',
                'titulo' => 'Ofício Judicial de Cumprimento - UBER do Brasil',
                'categoria' => 'Ofícios com Ordem Judicial',
                'subcategoria' => 'Ordem Judicial',
                'tipo' => 'docx',
                'arquivo' => 'Oficios/042_Oficio_Judicial_Uber.docx',
                'badge' => 'Ordem Judicial',
                'badge_class' => 'bg-warning-subtle text-warning border border-warning-subtle',
                'icone' => 'bi-hammer text-warning',
                'descricao' => 'Ofício transmitindo ordem do juiz para que a Uber entregue dados de trajetos e cadastros sob pena de multa diária.'
            ],
        ];
    }

    /**
     * Busca um modelo pelo slug
     */
    public static function getModelBySlug($slug)
    {
        $catalogo = self::getCatalogo();
        $slugNorm = strtolower(trim($slug));

        // 1. Busca por slug exato
        foreach ($catalogo as $item) {
            if ($item['slug'] === $slugNorm) {
                return $item;
            }
        }

        // 2. Busca flexível por nome de arquivo ou slug parcial
        foreach ($catalogo as $item) {
            $arqBase = strtolower(pathinfo($item['arquivo'], PATHINFO_FILENAME));
            if ($arqBase === $slugNorm || str_contains($arqBase, $slugNorm) || str_contains($item['slug'], $slugNorm) || str_contains($slugNorm, $item['slug'])) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Retorna o catálogo completo de modelos e manuais
     */
    public static function getCatalogo()
    {
        $configItens = config('cyber_catalog');
        if (is_array($configItens) && !empty($configItens)) {
            return $configItens;
        }

        $configFile = config_path('cyber_catalog.php');
        if (file_exists($configFile)) {
            $itens = require $configFile;
            if (is_array($itens) && !empty($itens)) {
                return $itens;
            }
        }

        return self::getCatalogoBase();
    }

    /**
     * Retorna o caminho físico do arquivo
     */
    public static function getFilePath($relPath)
    {
        // Se for PDF, verifica primeiro no diretório permanente de documentos cibernéticos
        $filename = basename($relPath);
        $localPdf = storage_path('app/documentos_ciberneticos/' . $filename);
        if (file_exists($localPdf)) {
            return $localPdf;
        }

        return self::basePath() . '/' . $relPath;
    }

    /**
     * Converte um arquivo DOCX em HTML limpo para o TinyMCE com substituição de placeholders
     */
    public static function carregarDocxComoHtml($relPath, $dados = [])
    {
        $filePath = self::getFilePath($relPath);
        if (!file_exists($filePath)) {
            return false;
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== TRUE) {
            return false;
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!$xml) return false;

        $dom = new \DOMDocument();
        @$dom->loadXML($xml);
        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $paras = $xpath->query('//w:p');
        if (!$paras || $paras->length === 0) return false;

        $html = '';
        foreach ($paras as $p) {
            $runs = $xpath->query('.//w:r', $p);
            $pText = '';
            foreach ($runs as $r) {
                $isBold = $xpath->query('.//w:b', $r)->length > 0;
                $isItalic = $xpath->query('.//w:i', $r)->length > 0;
                $textNodes = $xpath->query('.//w:t', $r);
                $text = '';
                foreach ($textNodes as $t) {
                    $text .= $t->nodeValue;
                }
                if ($text !== '') {
                    $escaped = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
                    if ($isBold) $escaped = '<strong>' . $escaped . '</strong>';
                    if ($isItalic) $escaped = '<em>' . $escaped . '</em>';
                    $pText .= $escaped;
                }
            }

            if (trim($pText) !== '') {
                $html .= '<p style="text-align: justify; line-height: 1.6; margin-bottom: 15px;">' . $pText . '</p>' . PHP_EOL;
            } else {
                $html .= '<p><br /></p>' . PHP_EOL;
            }
        }

        // Substituições inteligentes de placeholders padrão da PCPE
        $cidade = $dados['cidade'] ?? 'Afogados da Ingazeira';
        $dataExt = $dados['data_ext'] ?? date('d/m/Y');
        $numeroOficio = $dados['numero_oficio'] ?? '______';
        $boe = !empty($dados['boe']) ? $dados['boe'] : '____________________';
        $delegado = $dados['delegado'] ?? 'Bel. Leandro Miranda Mai';
        $delegacia = $dados['delegacia'] ?? '167ª Circunscrição Policial de Afogados da Ingazeira';
        $emailDelegacia = $dados['email_delegacia'] ?? 'dp167circ.afogados@policiacivil.pe.gov.br';

        // Regex replacements flexíveis
        $html = preg_replace('/Ofício\s+([X0-9_]+)\/20[0-9]{2}/i', "Ofício nº <strong>{$numeroOficio}</strong>", $html);
        $html = preg_replace('/Recife,\s+XX\s+de\s+XXXX\s+de\s+20[X0-9]{2}\.?/i', "{$cidade} - PE, {$dataExt}.", $html);
        $html = preg_replace('/Referência:\s+IP\s+[X0-9_\-\.\s]+/i', "BOE Ref.: <strong>{$boe}</strong>", $html);
        $html = preg_replace('/Bel\(a\)\.\s+[x_]+/i', $delegado, $html);
        $html = preg_replace('/Delegado\(a\)\s+de\s+Polícia\s+da\s+[x_]+/i', "Delegado(a) de Polícia Titular da {$delegacia}", $html);
        $html = preg_replace('/[x_]+@policiacivil\.pe\.gov\.br/i', $emailDelegacia, $html);
        $html = preg_replace('/[x_]+pp@(hotmail|gmail)\.com/i', '', $html);

        return $html;
    }

    /**
     * Autocomplete rápido de procedimentos por BOE ou IP
     */
    public static function buscarProcedimentosAutocomplete(string $termo): array
    {
        $termo = trim($termo);
        if ($termo === '') {
            return [];
        }

        try {
            $rows = DB::table('cadprincipal')
                ->where(function ($q) use ($termo) {
                    $q->where('BOE', 'LIKE', "%{$termo}%")
                      ->orWhere('IP', 'LIKE', "%{$termo}%")
                      ->orWhere('boe_pm', 'LIKE', "%{$termo}%");
                })
                ->orderByDesc('id')
                ->limit(10)
                ->get(['id', 'BOE', 'IP', 'incidencia_penal', 'data_fato', 'delegado', 'cidade']);

            return $rows->map(function ($r) {
                $df = '';
                if (!empty($r->data_fato)) {
                    try {
                        $df = Carbon::parse($r->data_fato)->format('d/m/Y');
                    } catch (\Exception $e) {
                        $df = (string) $r->data_fato;
                    }
                }
                return [
                    'id' => $r->id,
                    'boe' => (string) ($r->BOE ?? ''),
                    'ip' => (string) ($r->IP ?? ''),
                    'incidencia_penal' => (string) ($r->incidencia_penal ?? ''),
                    'data_fato' => $df,
                    'delegado' => (string) ($r->delegado ?? ''),
                    'cidade' => (string) ($r->cidade ?? ''),
                ];
            })->all();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Busca contexto completo de um procedimento no MySQL por BOE ou IP
     * (cadprincipal + boe_pessoas_vinculos + cadpessoa + cadcelular + cadveiculo + oitivas apfd_pessoas_detalhes)
     */
    public static function buscarContextoProcedimento(string $termo): ?array
    {
        $termo = trim($termo);
        if ($termo === '') {
            return null;
        }

        try {
            $reg = DB::table('cadprincipal')
                ->where('BOE', $termo)
                ->orWhere('IP', $termo)
                ->orderByDesc('id')
                ->first();

            if (!$reg) {
                $reg = DB::table('cadprincipal')
                    ->where('BOE', 'LIKE', "%{$termo}%")
                    ->orWhere('IP', 'LIKE', "%{$termo}%")
                    ->orWhere('boe_pm', 'LIKE', "%{$termo}%")
                    ->orderByDesc('id')
                    ->first();
            }

            if (!$reg) {
                return null;
            }

            $boe = trim((string) ($reg->BOE ?? ''));
            $ip = trim((string) ($reg->IP ?? ''));

            $dataFatoFmt = '';
            if (!empty($reg->data_fato)) {
                try {
                    $dataFatoFmt = Carbon::parse($reg->data_fato)->format('d/m/Y');
                } catch (\Exception $e) {
                    $dataFatoFmt = trim((string) $reg->data_fato);
                }
            }

            $horaFato = trim((string) ($reg->hora_fato ?? ''));
            $endFato = trim((string) ($reg->end_fato ?? ''));
            $incidencia = trim((string) ($reg->incidencia_penal ?? ''));
            $delegado = trim((string) ($reg->delegado ?: ($reg->bel_resp ?? 'Bel. Leandro Miranda Mai')));
            $escrivao = trim((string) ($reg->escrivao ?: ($reg->escr_resp ?? '')));
            $delegacia = trim((string) ($reg->delegacia ?: ($reg->dp_resp ?? '167ª Circunscrição Policial de Afogados da Ingazeira')));
            $cidade = trim((string) ($reg->cidade ?: ($reg->cid_resp ?? 'Afogados da Ingazeira')));
            $comarca = trim((string) ($reg->comarca ?: ($cidade ?: 'Afogados da Ingazeira')));
            $apreensao = trim((string) ($reg->Apreensao ?? ''));
            $meios = trim((string) ($reg->meios_empregados ?? ''));
            $motivacao = trim((string) ($reg->motivacao ?? ''));

            // 1. Pessoas vinculadas ao BOE
            $vitimas = [];
            $autores = [];
            $outrosEnvolvidos = [];

            if ($boe !== '') {
                $vinculos = DB::table('boe_pessoas_vinculos')->where('boe', $boe)->get();
                $pIds = $vinculos->pluck('pessoa_id')->filter()->unique()->values()->all();
                $pessoasMap = !empty($pIds)
                    ? DB::table('cadpessoa')->whereIn('IdCad', $pIds)->get()->keyBy('IdCad')
                    : collect();

                foreach ($vinculos as $v) {
                    $p = $pessoasMap->get($v->pessoa_id);
                    if (!$p) continue;
                    $itemP = [
                        'id' => $p->IdCad,
                        'nome' => trim((string) ($p->Nome ?? '')),
                        'cpf' => trim((string) ($p->CPF ?? '')),
                        'rg' => trim((string) ($p->RG ?? '')),
                        'telefone' => trim((string) ($p->Telefone ?? '')),
                        'endereco' => trim((string) ($p->Endereco ?? '')),
                        'nascimento' => trim((string) ($p->Nascimento ?? '')),
                        'mae' => trim((string) ($p->Mae ?? '')),
                        'pai' => trim((string) ($p->Pai ?? '')),
                        'est_civil' => trim((string) ($p->EstCivil ?? '')),
                        'naturalidade' => trim((string) ($p->Naturalidade ?? '')),
                        'profissao' => trim((string) ($p->Profissao ?? '')),
                        'alcunha' => trim((string) ($p->Alcunha ?? '')),
                        'tipo' => strtoupper(trim((string) ($v->tipo_vinculo ?? ''))),
                    ];
                    if ($itemP['nome'] === '') continue;

                    if (str_contains($itemP['tipo'], 'VITIMA')) {
                        $vitimas[] = $itemP;
                    } elseif (str_contains($itemP['tipo'], 'AUTOR') || str_contains($itemP['tipo'], 'INVESTIGADO') || str_contains($itemP['tipo'], 'IMPUTADO')) {
                        $autores[] = $itemP;
                    } else {
                        $outrosEnvolvidos[] = $itemP;
                    }
                }
            }

            // 2. Celulares vinculados ao BOE ou IP (cadcelular)
            $celulares = [];
            try {
                $celRows = DB::table('cadcelular')
                    ->where(function ($q) use ($boe, $ip) {
                        if ($boe !== '') $q->orWhere('boe', $boe);
                        if ($ip !== '') $q->orWhere('ip', $ip);
                    })
                    ->orderByDesc('id')
                    ->get();

                foreach ($celRows as $c) {
                    $celulares[] = [
                        'pessoa' => trim((string) ($c->pessoa ?? '')),
                        'telefone' => trim((string) ($c->telefone ?? '')),
                        'imei1' => preg_replace('/\D+/', '', (string) ($c->imei1 ?? '')),
                        'imei2' => preg_replace('/\D+/', '', (string) ($c->imei2 ?? '')),
                        'processo' => trim((string) ($c->processo ?? '')),
                        'status' => trim((string) ($c->status ?? '')),
                    ];
                }
            } catch (\Exception $e) {}

            // 3. Veículos vinculados ao BOE ou IP (cadveiculo)
            $veiculos = [];
            try {
                $veicRows = DB::table('cadveiculo')
                    ->where(function ($q) use ($boe, $ip) {
                        if ($boe !== '') $q->orWhere('boe', $boe);
                        if ($ip !== '') $q->orWhere('ip', $ip);
                    })
                    ->orderByDesc('id')
                    ->get();

                foreach ($veicRows as $vc) {
                    $veiculos[] = [
                        'veiculo' => trim((string) ($vc->veiculo ?? '')),
                        'placa' => strtoupper(trim((string) ($vc->placa ?? ''))),
                        'chassi' => strtoupper(trim((string) ($vc->chassi ?? ''))),
                        'pessoa' => trim((string) ($vc->pessoa ?? '')),
                    ];
                }
            } catch (\Exception $e) {}

            // 4. Textos de oitivas salvas (apfd_pessoas_detalhes) para mineração de indicadores (e-mails, @perfis, IPs, PIX, telefones, IMEIs)
            $textoConsolidado = implode("\n", array_filter([$apreensao, $meios, $motivacao]));
            $qtdOitivas = 0;
            try {
                $oitivas = DB::table('apfd_pessoas_detalhes')
                    ->where('cadprincipal_id', $reg->id)
                    ->whereNotNull('interrogatorio')
                    ->where('interrogatorio', '!=', '')
                    ->pluck('interrogatorio');

                foreach ($oitivas as $htmlOitiva) {
                    $qtdOitivas++;
                    $textoConsolidado .= "\n" . html_entity_decode(strip_tags((string) $htmlOitiva), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            } catch (\Exception $e) {}

            $indicadoresOitivas = self::extrairIndicadoresDeTexto($textoConsolidado);

            // Consolida listas únicas prontas para preenchimento automático
            $cpfsAutores = array_values(array_unique(array_filter(array_map(fn($p) => $p['cpf'], $autores))));
            $cpfsVitimas = array_values(array_unique(array_filter(array_map(fn($p) => $p['cpf'], $vitimas))));
            $telsAutores = array_values(array_unique(array_filter(array_map(fn($p) => $p['telefone'], $autores))));
            $telsVitimas = array_values(array_unique(array_filter(array_map(fn($p) => $p['telefone'], $vitimas))));

            $imeis = [];
            foreach ($celulares as $cel) {
                if (!empty($cel['imei1'])) $imeis[] = $cel['imei1'];
                if (!empty($cel['imei2'])) $imeis[] = $cel['imei2'];
                if (!empty($cel['telefone'])) $telsAutores[] = $cel['telefone'];
            }
            $imeis = array_values(array_unique(array_merge($imeis, $indicadoresOitivas['imeis'])));

            $placas = array_values(array_unique(array_filter(array_merge(
                array_map(fn($v) => $v['placa'], $veiculos),
                $indicadoresOitivas['placas']
            ))));

            $periodoInicio = $dataFatoFmt !== '' ? $dataFatoFmt : now()->subDays(30)->format('d/m/Y');
            $periodoFim = date('d/m/Y');

            return [
                'cadprincipal_id' => $reg->id,
                'boe' => $boe,
                'boe_pm' => trim((string) ($reg->boe_pm ?? '')),
                'ip' => $ip,
                'delegado' => $delegado,
                'escrivao' => $escrivao,
                'delegacia' => $delegacia,
                'cidade' => $cidade,
                'comarca' => $comarca,
                'data_fato' => $dataFatoFmt,
                'hora_fato' => $horaFato,
                'end_fato' => $endFato,
                'incidencia_penal' => $incidencia,
                'apreensao' => $apreensao,
                'periodo_inicio' => $periodoInicio,
                'periodo_fim' => $periodoFim,
                'vitima_nome' => $vitimas[0]['nome'] ?? '',
                'vitima_cpf' => $vitimas[0]['cpf'] ?? '',
                'vitima_telefone' => $vitimas[0]['telefone'] ?? '',
                'autor_nome' => $autores[0]['nome'] ?? '',
                'autor_cpf' => $autores[0]['cpf'] ?? '',
                'autor_telefone' => $autores[0]['telefone'] ?? '',
                'vitimas' => $vitimas,
                'autores' => $autores,
                'outros_envolvidos' => $outrosEnvolvidos,
                'celulares' => $celulares,
                'veiculos' => $veiculos,
                'qtd_oitivas_lidas' => $qtdOitivas,
                'sugestoes' => [
                    'cpfs_investigados' => $cpfsAutores,
                    'cpfs_vitimas' => $cpfsVitimas,
                    'cpfs_oitivas' => $indicadoresOitivas['cpfs'],
                    'telefones_investigados' => array_values(array_unique(array_filter($telsAutores))),
                    'telefones_vitimas' => $telsVitimas,
                    'telefones_oitivas' => $indicadoresOitivas['telefones'],
                    'emails' => $indicadoresOitivas['emails'],
                    'perfis' => $indicadoresOitivas['perfis'],
                    'ips' => $indicadoresOitivas['ips'],
                    'imeis' => $imeis,
                    'placas' => $placas,
                    'chaves_pix' => $indicadoresOitivas['chaves_pix'],
                ],
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Extrai e-mails, URLs/@perfis de redes sociais, IPs, IMEIs, telefones, CPFs, placas e chaves PIX de textos de oitivas/apreensão
     */
    public static function extrairIndicadoresDeTexto(string $texto): array
    {
        $res = [
            'emails' => [],
            'perfis' => [],
            'ips' => [],
            'imeis' => [],
            'telefones' => [],
            'cpfs' => [],
            'placas' => [],
            'chaves_pix' => [],
        ];

        if (trim($texto) === '') {
            return $res;
        }

        // E-mails (ignora institucionais da PCPE/SDS)
        if (preg_match_all('/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}/u', $texto, $m)) {
            foreach ($m[0] as $em) {
                $emLow = strtolower($em);
                if (!str_contains($emLow, 'policiacivil.pe.gov.br') && !str_contains($emLow, 'sds.pe.gov.br')) {
                    $res['emails'][] = $emLow;
                }
            }
        }

        // URLs de redes sociais / e-commerce
        if (preg_match_all('#https?://(?:www\.)?(?:instagram\.com|facebook\.com|fb\.com|tiktok\.com|twitter\.com|x\.com|olx\.com\.br|mercadolivre\.com\.br|shopee\.com\.br)/[^\s"<>\),;]+#iu', $texto, $m)) {
            foreach ($m[0] as $url) {
                $res['perfis'][] = rtrim($url, '.,;:)');
            }
        }

        // @handles (que não sejam parte de e-mail)
        if (preg_match_all('/(?<![a-zA-Z0-9._%+\-])@([a-zA-Z0-9._]{3,32})/u', $texto, $m)) {
            foreach ($m[1] as $handle) {
                $hLow = strtolower($handle);
                if (!in_array($hLow, ['gmail', 'hotmail', 'outlook', 'icloud', 'yahoo', 'uol', 'bol'], true)) {
                    $res['perfis'][] = '@' . $handle;
                }
            }
        }

        // Endereços IPv4
        if (preg_match_all('/\b(?:(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\.){3}(?:25[0-5]|2[0-4]\d|[01]?\d\d?)\b/', $texto, $m)) {
            $res['ips'] = $m[0];
        }

        // IMEIs (15 dígitos começando tipicamente com 35 ou 86, ou precedidos de IMEI)
        if (preg_match_all('/\b(?:35|86)\d{13}\b/', $texto, $m)) {
            $res['imeis'] = $m[0];
        }
        if (preg_match_all('/IMEI[\s:nº#-]*([0-9]{14,16})/iu', $texto, $m)) {
            $res['imeis'] = array_merge($res['imeis'], $m[1]);
        }

        // CPFs formatados
        if (preg_match_all('/\b\d{3}\.\d{3}\.\d{3}-\d{2}\b/', $texto, $m)) {
            $res['cpfs'] = $m[0];
        }

        // CNPJs formatados (úteis para PIX/Empresas)
        if (preg_match_all('/\b\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}\b/', $texto, $m)) {
            $res['chaves_pix'] = array_merge($res['chaves_pix'], $m[0]);
        }

        // Chaves PIX Aleatórias (UUID v4)
        if (preg_match_all('/\b[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}\b/', $texto, $m)) {
            $res['chaves_pix'] = array_merge($res['chaves_pix'], $m[0]);
        }

        // Telefones brasileiros (ignora o fixo da delegacia 3838-8777/8778/8780)
        if (preg_match_all('/(?:\+55\s*)?\(?\b[1-9][0-9]\)?\s*9?\d{4}[-\s]?\d{4}\b/', $texto, $m)) {
            foreach ($m[0] as $tel) {
                if (!preg_match('/3838[-\s]?877[78]|3838[-\s]?8780/', $tel)) {
                    $res['telefones'][] = trim($tel);
                }
            }
        }

        // Placas Mercosul ou antigas quando precedidas de placa/veículo ou padrão explícito com hífen/Mercosul
        if (preg_match_all('/\b[A-Z]{3}-[0-9][A-Z0-9][0-9]{2}\b/', $texto, $m)) {
            $res['placas'] = array_merge($res['placas'], $m[0]);
        }
        if (preg_match_all('/placa[\s:nº]*([A-Z]{3}-?[0-9][A-Z0-9][0-9]{2})/iu', $texto, $m)) {
            foreach ($m[1] as $pl) {
                $res['placas'][] = strtoupper($pl);
            }
        }

        foreach ($res as $k => $arr) {
            $res[$k] = array_values(array_unique(array_filter($arr)));
        }

        return $res;
    }

    /**
     * Converte campo texto multilinhas/separado por vírgula ou ponto-e-vírgula em array limpo de itens
     */
    public static function parseListaAlvos($valor, bool $separarPorVirgula = true): array
    {
        if (is_array($valor)) {
            return array_values(array_unique(array_filter(array_map('trim', $valor))));
        }
        $str = trim((string) $valor);
        if ($str === '') {
            return [];
        }
        $pattern = $separarPorVirgula ? '/[\r\n,;]+/' : '/[\r\n]+/';
        $partes = preg_split($pattern, $str) ?: [];
        return array_values(array_unique(array_filter(array_map('trim', $partes))));
    }

    /**
     * Enriquece $dados com informações do procedimento no banco (se houver BOE ou IP)
     * e prepara arrays padronizados para todos os 61 templates Blade.
     */
    public static function normalizarEEnriquecerDados(array $dados): array
    {
        $termoBusca = trim((string) ($dados['boe'] ?? '')) ?: trim((string) ($dados['ip'] ?? ''));
        if ($termoBusca !== '') {
            $ctx = self::buscarContextoProcedimento($termoBusca);
            if ($ctx) {
                // Preenche apenas campos institucionais/fáticos que não foram sobrescritos explicitamente pelo usuário
                foreach ([
                    'boe', 'boe_pm', 'ip', 'delegado', 'escrivao', 'delegacia', 'cidade', 'comarca',
                    'data_fato', 'hora_fato', 'end_fato', 'incidencia_penal', 'apreensao',
                    'vitima_nome', 'vitima_cpf', 'vitima_telefone',
                    'autor_nome', 'autor_cpf', 'autor_telefone',
                ] as $campo) {
                    if (empty($dados[$campo]) && !empty($ctx[$campo])) {
                        $dados[$campo] = $ctx[$campo];
                    }
                }
                // Sobrescreve os defaults genéricos se o procedimento tiver valor específico no banco
                if (!empty($ctx['delegado']) && ($dados['delegado'] ?? '') === 'Bel. Leandro Miranda Mai') {
                    $dados['delegado'] = $ctx['delegado'];
                }
                if (!empty($ctx['delegacia']) && str_contains((string) ($dados['delegacia'] ?? ''), '167ª Circunscrição')) {
                    $dados['delegacia'] = $ctx['delegacia'];
                }
                if (!empty($ctx['cidade']) && ($dados['cidade'] ?? '') === 'Afogados da Ingazeira') {
                    $dados['cidade'] = $ctx['cidade'];
                }
                if (!empty($ctx['comarca']) && ($dados['comarca'] ?? '') === 'Afogados da Ingazeira') {
                    $dados['comarca'] = $ctx['comarca'];
                }
                if (empty($dados['periodo_inicio_custom']) && !empty($ctx['data_fato'])) {
                    $dados['periodo_inicio'] = $dados['periodo_inicio'] ?: $ctx['data_fato'];
                }

                // Se listas de alvos vieram vazias (ex.: abertura direta via Copilot), hidrata com dados do banco!
                if (empty($dados['cpfs_alvos']) && !empty($ctx['sugestoes']['cpfs_investigados'])) {
                    $dados['cpfs_alvos'] = $ctx['sugestoes']['cpfs_investigados'];
                }
                if (empty($dados['telefones_alvos']) && !empty($ctx['sugestoes']['telefones_investigados'])) {
                    $dados['telefones_alvos'] = $ctx['sugestoes']['telefones_investigados'];
                }
                if (empty($dados['imeis_alvos']) && !empty($ctx['sugestoes']['imeis'])) {
                    $dados['imeis_alvos'] = $ctx['sugestoes']['imeis'];
                }
                if (empty($dados['placas_alvos']) && !empty($ctx['sugestoes']['placas'])) {
                    $dados['placas_alvos'] = $ctx['sugestoes']['placas'];
                }
                if (empty($dados['emails_alvos']) && !empty($ctx['sugestoes']['emails'])) {
                    $dados['emails_alvos'] = $ctx['sugestoes']['emails'];
                }
                if (empty($dados['perfis_alvos']) && !empty($ctx['sugestoes']['perfis'])) {
                    $dados['perfis_alvos'] = $ctx['sugestoes']['perfis'];
                }
                if (empty($dados['endereco_alvo']) && !empty($ctx['end_fato'])) {
                    $dados['endereco_alvo'] = $ctx['end_fato'];
                }
            }
        }

        // Referência consolidada dos autos (IP + BOE)
        $ip = trim((string) ($dados['ip'] ?? ''));
        $boe = trim((string) ($dados['boe'] ?? ''));
        if ($ip !== '' && $boe !== '') {
            $dados['referencia_autos'] = "IP nº {$ip} | BOE nº {$boe}";
        } elseif ($ip !== '') {
            $dados['referencia_autos'] = "IP nº {$ip}";
        } elseif ($boe !== '') {
            $dados['referencia_autos'] = "BOE nº {$boe}";
        } else {
            $dados['referencia_autos'] = 'Procedimento Policial Investigativo';
        }

        // Normalização de listas de alvos para uso direto nos templates Blade
        $dados['lista_cpfs'] = self::parseListaAlvos($dados['cpfs_alvos'] ?? ($dados['autor_cpf'] ?? ''));
        $dados['lista_telefones'] = self::parseListaAlvos($dados['telefones_alvos'] ?? ($dados['telefone_alvo'] ?? ($dados['autor_telefone'] ?? '')));
        $dados['lista_emails'] = self::parseListaAlvos($dados['emails_alvos'] ?? '');
        $dados['lista_perfis'] = self::parseListaAlvos($dados['perfis_alvos'] ?? ($dados['perfil_alvo'] ?? ''), false);
        if (count($dados['lista_perfis']) === 1 && str_contains($dados['lista_perfis'][0], ',')) {
            $dados['lista_perfis'] = self::parseListaAlvos($dados['lista_perfis'][0], true);
        }
        $dados['lista_imeis'] = self::parseListaAlvos($dados['imeis_alvos'] ?? '');
        $dados['lista_placas'] = self::parseListaAlvos($dados['placas_alvos'] ?? '');
        $dados['lista_pix'] = self::parseListaAlvos($dados['chaves_pix'] ?? ($dados['pix_chave'] ?? ''));
        $dados['lista_hospedes'] = self::parseListaAlvos($dados['hospedes_alvos'] ?? '', false);
        if (empty($dados['lista_hospedes']) && (!empty($dados['autor_nome']) || !empty($dados['autor_cpf']))) {
            $dados['lista_hospedes'] = [trim(($dados['autor_nome'] ?? '') . (!empty($dados['autor_cpf']) ? ' | CPF: ' . $dados['autor_cpf'] : ''))];
        }

        // Lista estruturada de conexões IP (IP | Porta | Data/Hora UTC)
        $conexoesParsed = [];
        $linhasIp = self::parseListaAlvos($dados['conexoes_ip'] ?? '', false);
        if (!empty($linhasIp)) {
            foreach ($linhasIp as $linha) {
                $cols = array_map('trim', preg_split('/[|;]+/', $linha) ?: []);
                $conexoesParsed[] = [
                    'ip' => $cols[0] ?? $linha,
                    'porta' => $cols[1] ?? ($dados['porta_logica'] ?? 'Não informada'),
                    'data_hora' => $cols[2] ?? ($dados['timestamp_utc'] ?? ''),
                ];
            }
        } elseif (!empty($dados['ip_alvo'])) {
            $conexoesParsed[] = [
                'ip' => trim((string) $dados['ip_alvo']),
                'porta' => trim((string) ($dados['porta_logica'] ?? 'Não informada')),
                'data_hora' => trim((string) ($dados['timestamp_utc'] ?? '')),
            ];
        }
        $dados['lista_conexoes_ip'] = $conexoesParsed;

        // Período padrão
        $dados['periodo_inicio'] = !empty($dados['periodo_inicio']) ? $dados['periodo_inicio'] : (!empty($dados['data_fato']) ? $dados['data_fato'] : now()->subDays(30)->format('d/m/Y'));
        $dados['periodo_fim'] = !empty($dados['periodo_fim']) ? $dados['periodo_fim'] : date('d/m/Y');

        // Justificativa criminal dinâmica baseada na natureza real do BOE (elimina o texto fixo de homicídio/tráfico)
        $incidencia = trim((string) ($dados['incidencia_penal'] ?? ''));
        $dataFato = trim((string) ($dados['data_fato'] ?? ''));
        $endFato = trim((string) ($dados['end_fato'] ?? ''));
        $vitimaNome = trim((string) ($dados['vitima_nome'] ?? ''));
        $autorNome = trim((string) ($dados['autor_nome'] ?? ''));

        if (!empty($dados['justificativa_custom'])) {
            $dados['paragrafo_justificativa'] = trim((string) $dados['justificativa_custom']);
        } elseif ($incidencia !== '') {
            $compl = [];
            if ($dataFato !== '') $compl[] = "fato registrado em {$dataFato}";
            if ($vitimaNome !== '') $compl[] = "figurando como vítima/comunicante {$vitimaNome}";
            $sufixo = !empty($compl) ? ' (' . implode(', ', $compl) . ')' : '';
            $dados['paragrafo_justificativa'] = "Ressalta-se que a presente requisição é imprescindível para a instrução de investigação criminal em trâmite nesta Unidade Policial ({$dados['referencia_autos']}), destinada à apuração de autoria, materialidade e circunstâncias do delito de {$incidencia}{$sufixo}.";
        } else {
            $dados['paragrafo_justificativa'] = "Ressalta-se que a presente requisição é imprescindível para a instrução de procedimento investigativo policial em trâmite nesta Unidade Policial ({$dados['referencia_autos']}), visando à completa elucidação da materialidade e autoria delitiva.";
        }

        // Síntese fática automática para Representações Judiciais
        if (!empty($dados['resumo_fatico'])) {
            $dados['paragrafo_fatico'] = trim((string) $dados['resumo_fatico']);
        } else {
            $partesFato = [];
            $partesFato[] = "Trata-se de procedimento investigativo policial ({$dados['referencia_autos']}) instaurado no âmbito da {$dados['delegacia']}";
            if ($incidencia !== '') {
                $partesFato[] = "para apurar a prática, em tese, do delito de {$incidencia}";
            }
            if ($dataFato !== '') {
                $partesFato[] = "ocorrido em {$dataFato}" . (!empty($dados['hora_fato']) ? " por volta das {$dados['hora_fato']}" : '');
            }
            if ($endFato !== '') {
                $partesFato[] = "tendo como local/referência {$endFato}";
            }
            if ($vitimaNome !== '') {
                $partesFato[] = "em prejuízo de {$vitimaNome}";
            }
            if ($autorNome !== '' && !in_array(strtoupper($autorNome), ['DESCONHECIDO', 'NÃO IDENTIFICADO', 'NAO IDENTIFICADO'], true)) {
                $partesFato[] = "figurando como investigado(a) {$autorNome}" . (!empty($dados['autor_cpf']) ? " (CPF {$dados['autor_cpf']})" : '');
            }
            $dados['paragrafo_fatico'] = implode(', ', $partesFato) . '. Esgotadas as diligências ordinárias de campo, verificou-se a imprescindibilidade do afastamento judicial do sigilo telemático/eletrônico ora requerido como único meio idôneo e proporcional para individualização da autoria e colheita de elementos informativos.';
        }

        // Dados judiciais padrão para Representações e Ofícios de Cumprimento de Decisão Judicial
        $dados['vara_judicial'] = !empty($dados['vara_judicial'])
            ? trim((string) $dados['vara_judicial'])
            : 'Vara Criminal da Comarca de ' . ($dados['comarca'] ?: $dados['cidade']);
        $dados['processo_judicial'] = trim((string) ($dados['processo_judicial'] ?? ''));
        $dados['juiz_nome'] = trim((string) ($dados['juiz_nome'] ?? ''));

        return $dados;
    }

    /**
     * Retorna a configuração de campos do Mini-Modal de Preenchimento Inteligente
     * para cada um dos 56 modelos editáveis + cards rápidos.
     */
    public static function getEsquemasModal(): array
    {
        $dicaGoogle = 'Google (Ofício Administrativo - Art. 15 §3º Marco Civil): para fornecimento administrativo direto sem ordem judicial prévia, o Google costuma exigir enquadramento em Lei 12.850/2013 (Organização Criminosa), Lei 9.613/98 (Lavagem de Dinheiro), Art. 13-A do CPP (Sequestro, Cárcere, Tráfico de Pessoas, Extorsão Qualificada/Mediante Sequestro) ou ECA Art. 239. Para estelionato/furto simples, recomenda-se enviar Preservação Cautelar imediata + Representação Judicial.';
        $dicaMeta = 'Meta / WhatsApp (Ofício Administrativo): em sede administrativa sem ordem judicial, a plataforma atende prontamente Pedidos de Preservação (Art. 13/15 Marco Civil) e requisições enquadradas no Art. 15 da Lei 12.850/2013, Art. 17-B da Lei 9.613/98 (Lavagem de Capitais), Art. 13-A do CPP ou ECA Art. 241-A. Para demais delitos, utilize a Preservação + Representação de Quebra Telemática.';

        $camposCadastroPadrao = [
            ['name' => 'cpfs_alvos', 'label' => 'CPF(s) / CNPJ(s) Investigado(s)', 'type' => 'textarea', 'rows' => 2, 'source' => 'cpfs', 'placeholder' => 'Um por linha ou separados por vírgula (preenchido automaticamente do BOE quando disponível)'],
            ['name' => 'telefones_alvos', 'label' => 'Telefone(s) Vinculado(s)', 'type' => 'textarea', 'rows' => 2, 'source' => 'telefones', 'placeholder' => 'Ex: +55 (87) 99999-8888'],
            ['name' => 'emails_alvos', 'label' => 'E-mail(s) Alvo(s) (Opcional)', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails', 'placeholder' => 'Ex: suspeito@gmail.com'],
            ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio', 'placeholder' => 'DD/MM/AAAA'],
            ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim', 'placeholder' => 'DD/MM/AAAA'],
        ];

        $camposJudiciaisHeader = [
            ['name' => 'processo_judicial', 'label' => 'Nº do Processo Judicial (PJe)', 'type' => 'text', 'col' => 6, 'placeholder' => 'Ex: 0001234-56.2026.8.17.2130'],
            ['name' => 'vara_judicial', 'label' => 'Juízo / Vara Expedidora', 'type' => 'text', 'col' => 6, 'source' => 'vara_judicial', 'placeholder' => 'Ex: Vara Criminal da Comarca de Afogados da Ingazeira'],
            ['name' => 'juiz_nome', 'label' => 'Nome do(a) Magistrado(a) (Opcional - se minuta de mandado)', 'type' => 'text', 'col' => 12, 'placeholder' => 'Deixe em branco para constar apenas Juiz(a) de Direito da Vara ou Ofício de Encaminhamento'],
        ];

        $camposRepHeader = [
            ['name' => 'vara_judicial', 'label' => 'Juízo Destinatário', 'type' => 'text', 'col' => 7, 'source' => 'vara_judicial', 'placeholder' => 'Ex: Vara Criminal da Comarca de Afogados da Ingazeira'],
            ['name' => 'processo_judicial', 'label' => 'Nº Processo / Cautelar (se já houver)', 'type' => 'text', 'col' => 5, 'placeholder' => 'Opcional'],
            ['name' => 'resumo_fatico', 'label' => 'Síntese Fática da Investigação (Gerada automaticamente do BOE - edite se desejar)', 'type' => 'textarea', 'rows' => 3, 'source' => 'sintese_fatica'],
        ];

        return [
            // 1. FINANCEIRO & PIX
            'oficio_bacen_pix' => [
                'subtitulo' => 'Rastreamento de Chaves PIX (DICT) e Contas no Sistema Financeiro (CCS)',
                'campos' => [
                    ['name' => 'pix_tipo', 'label' => 'Tipo Principal do Identificador', 'type' => 'select', 'col' => 4, 'options' => ['CPF/CNPJ' => 'CPF / CNPJ', 'TELEFONE' => 'Telefone Celular', 'EMAIL' => 'E-mail', 'ALEATORIA' => 'Chave Aleatória (EVP)', 'MULTIPLOS' => 'Múltiplos Identificadores']],
                    ['name' => 'chaves_pix', 'label' => 'Chave(s) PIX / CPF(s) / Identificador(es) Alvo', 'type' => 'textarea', 'rows' => 3, 'col' => 8, 'source' => 'pix_ou_cpf', 'placeholder' => 'Informe 1 ou mais chaves PIX, CPFs, telefones ou e-mails (um por linha)'],
                ],
            ],
            'oficio_bancos_digitais' => [
                'subtitulo' => 'Dados Cadastrais, Selfie Biométrica, Logs de Criação e Extrato Bancário',
                'campos' => [
                    ['name' => 'banco_nome', 'label' => 'Instituição Financeira / Banco Destinatário', 'type' => 'text', 'col' => 6, 'placeholder' => 'Ex: NU PAGAMENTOS S.A. (NUBANK), BANCO INTER, PAGBANK, MERCADO PAGO'],
                    ['name' => 'banco_agencia', 'label' => 'Agência (Opcional)', 'type' => 'text', 'col' => 3, 'placeholder' => 'Ex: 0001'],
                    ['name' => 'banco_conta', 'label' => 'Conta (Opcional)', 'type' => 'text', 'col' => 3, 'placeholder' => 'Ex: 123456-7'],
                    ['name' => 'chaves_pix', 'label' => 'Chave PIX / Titular Favorecido (Opcional)', 'type' => 'text', 'col' => 12, 'source' => 'pix_ou_autor', 'placeholder' => 'Chave PIX ou nome que apareceu no comprovante'],
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_ecommerce' => [
                'subtitulo' => 'Requisição de Compras, Endereços de Entrega, Cartões e IP a Marketplaces',
                'campos' => [
                    ['name' => 'empresa_alvo', 'label' => 'Plataforma de E-Commerce Destinatária', 'type' => 'text', 'col' => 12, 'placeholder' => 'Ex: MERCADO LIVRE (EBAZAR.COM.BR LTDA) / SHOPEE BRASIL / AMAZON'],
                    ['name' => 'perfis_alvos', 'label' => 'Link do Anúncio / ID do Pedido / Conta (Opcional)', 'type' => 'text', 'col' => 12, 'source' => 'perfis', 'placeholder' => 'URL do anúncio ou código da transação, se houver'],
                    ...$camposCadastroPadrao,
                ],
            ],

            // 2. REDES SOCIAIS & BIG TECHS
            'oficio_meta_instagram' => [
                'subtitulo' => 'Dados Cadastrais, E-mail/Telefone de Recuperação, Machine Cookies e IPs + Porta Lógica',
                'dica_juridica' => $dicaMeta,
                'campos' => [
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) / URL(s) / @Username / ID (Instagram ou Facebook)', 'type' => 'textarea', 'rows' => 3, 'source' => 'perfis', 'placeholder' => 'Ex: @perfil_investigado ou https://www.instagram.com/perfil_investigado (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial dos Logs', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final dos Logs', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_whatsapp' => [
                'subtitulo' => 'Dados Cadastrais, Foto, E-mail de Recuperação, IMEI, IPs+Porta UTC e WhatsApp Pay',
                'dica_juridica' => $dicaMeta,
                'campos' => [
                    ['name' => 'telefones_alvos', 'label' => 'Linha(s) Telefônica(s) / Conta(s) WhatsApp (com DDD)', 'type' => 'textarea', 'rows' => 3, 'source' => 'telefones', 'placeholder' => 'Ex: +55 (87) 99999-8888 (uma por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_meta_excluir_fake' => [
                'subtitulo' => 'Requisição de Dados Cadastrais + Remoção Imediata de Perfil Falso (Falsa Identidade / Golpes)',
                'campos' => [
                    ['name' => 'perfis_alvos', 'label' => 'URL ou @Username do Perfil Falso (Fake)', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis', 'placeholder' => 'Ex: https://www.instagram.com/perfil_falso ou @perfil_falso'],
                    ['name' => 'vitima_nome', 'label' => 'Nome da Vítima Personificada', 'type' => 'text', 'col' => 7, 'source' => 'vitima_nome'],
                    ['name' => 'vitima_cpf', 'label' => 'CPF da Vítima (Opcional)', 'type' => 'text', 'col' => 5, 'source' => 'vitima_cpf'],
                    ['name' => 'periodo_inicio', 'label' => 'Logs Cadastrais/IPs Desde', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'processo_judicial', 'label' => 'Nº Processo Judicial (Somente se houver liminar)', 'type' => 'text', 'col' => 6, 'placeholder' => 'Deixe vazio se for ofício policial direto'],
                ],
            ],
            'oficio_meta_recuperar_perfil' => [
                'subtitulo' => 'Restauração de Conta Hackeada da Vítima + Dados Cadastrais/IPs do Invasor',
                'campos' => [
                    ['name' => 'perfil_invadido', 'label' => '@Perfil Original da Vítima (ou URL)', 'type' => 'text', 'col' => 6, 'source' => 'primeiro_perfil', 'placeholder' => 'Ex: @maria.silva'],
                    ['name' => 'perfil_renomeado', 'label' => '@Perfil Renomeado pelo Invasor (se mudou)', 'type' => 'text', 'col' => 6, 'placeholder' => 'Opcional - deixe vazio se manteve o mesmo @'],
                    ['name' => 'data_invasao', 'label' => 'Data da Invasão', 'type' => 'text', 'col' => 4, 'source' => 'data_fato', 'placeholder' => 'DD/MM/AAAA'],
                    ['name' => 'vitima_nome', 'label' => 'Nome da Vítima Titular', 'type' => 'text', 'col' => 8, 'source' => 'vitima_nome'],
                    ['name' => 'email_novo_seguro', 'label' => 'NOVO E-mail Seguro da Vítima (sem vínculo prévio com Meta, para receber o link)', 'type' => 'text', 'col' => 12, 'placeholder' => 'Ex: maria.recuperacao2026@gmail.com'],
                    ['name' => 'email_antigo', 'label' => 'E-mail Antigo Cadastrado na Conta', 'type' => 'text', 'col' => 6, 'source' => 'primeiro_email', 'placeholder' => 'Ex: maria_antigo@hotmail.com'],
                    ['name' => 'telefone_antigo', 'label' => 'Telefone Antigo Vinculado à Conta', 'type' => 'text', 'col' => 6, 'source' => 'vitima_telefone', 'placeholder' => 'Ex: +55 (87) 99999-0000'],
                ],
            ],
            'oficio_google_email' => [
                'subtitulo' => 'Dados Cadastrais da Conta Google, Recuperação, IPs, Android ID, IMEIs e Google Pay',
                'dica_juridica' => $dicaGoogle,
                'campos' => [
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Google / Endereço(s) Gmail Alvo', 'type' => 'textarea', 'rows' => 3, 'source' => 'emails', 'placeholder' => 'Ex: investigado@gmail.com (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_google_imei' => [
                'subtitulo' => 'Identificação de Contas Google Logadas em Aparelho Android por IMEI',
                'dica_juridica' => $dicaGoogle,
                'campos' => [
                    ['name' => 'imeis_alvos', 'label' => 'Número(s) de IMEI do(s) Aparelho(s) (15 dígitos)', 'type' => 'textarea', 'rows' => 3, 'source' => 'imeis', 'placeholder' => 'Preenchido automaticamente se o celular estiver cadastrado no BOE, ou digite 1 IMEI por linha'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_google_preservacao' => [
                'subtitulo' => 'Congelamento Cautelar de Logs, Gmail, Fotos, Drive e Localização (Art. 13/15 Marco Civil)',
                'campos' => [
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Google / Gmail a Preservar', 'type' => 'textarea', 'rows' => 3, 'source' => 'emails', 'placeholder' => 'Ex: alvo@gmail.com (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial a Preservar', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final a Preservar', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_google_street_view' => [
                'subtitulo' => 'Solicitação de Imagens Originais Sem Desfoque (Placas e Fachadas) do Street View',
                'dica_juridica' => $dicaGoogle,
                'campos' => [
                    ['name' => 'endereco_alvo', 'label' => 'Endereço / Logradouro da Captura', 'type' => 'text', 'col' => 12, 'source' => 'end_fato', 'placeholder' => 'Ex: Rua Manoel Virgínio Sobrinho, Centro, Afogados da Ingazeira - PE'],
                    ['name' => 'coordenadas_gps', 'label' => 'Coordenadas Geográficas (Latitude, Longitude)', 'type' => 'text', 'col' => 7, 'placeholder' => 'Ex: -7.750821, -37.639145'],
                    ['name' => 'data_captura', 'label' => 'Mês/Ano da Imagem no Street View', 'type' => 'text', 'col' => 5, 'source' => 'data_fato', 'placeholder' => 'Ex: ago/2025'],
                    ['name' => 'placas_alvos', 'label' => 'Placa(s) / Alvo Visualizado (Opcional)', 'type' => 'text', 'col' => 12, 'source' => 'placas', 'placeholder' => 'Ex: Veículo placa ABC-1D23 / Fachada do imóvel'],
                ],
            ],
            'oficio_apple_email' => [
                'subtitulo' => 'Dados Cadastrais de Apple ID / iCloud, Recuperação, IPs, IMEIs e Serial Number',
                'campos' => [
                    ['name' => 'emails_alvos', 'label' => 'Apple ID / E-mail(s) Vinculado(s) ao iCloud', 'type' => 'textarea', 'rows' => 3, 'source' => 'emails', 'placeholder' => 'Ex: usuario@icloud.com ou usuario@gmail.com (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_apple_imei' => [
                'subtitulo' => 'Identificação de Contas iCloud / Apple ID Vinculadas a iPhone/iPad por IMEI ou Serial',
                'campos' => [
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) ou Número(s) de Série do Aparelho Apple', 'type' => 'textarea', 'rows' => 3, 'source' => 'imeis', 'placeholder' => 'Preenchido automaticamente do cadastro de celulares do BOE, ou informe 1 por linha'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_apple_preservacao' => [
                'subtitulo' => 'Preservação Cautelar de Backups, Logs e Conteúdo iCloud (Marco Civil Art. 13/15)',
                'campos' => [
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Apple ID / E-mail(s) ou IMEI(s) a Preservar', 'type' => 'textarea', 'rows' => 3, 'source' => 'emails_ou_imeis', 'placeholder' => 'Informe o e-mail do Apple ID ou IMEI do aparelho'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_tiktok' => [
                'subtitulo' => 'Dados Cadastrais, Telefone/E-mail de Ativação, Cartões e Logs de IP no TikTok',
                'campos' => [
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) ou URL(s) no TikTok', 'type' => 'textarea', 'rows' => 3, 'source' => 'perfis', 'placeholder' => 'Ex: @usuario_alvo ou https://www.tiktok.com/@usuario_alvo'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_microsoft' => [
                'subtitulo' => 'Dados Cadastrais de Contas Outlook / Hotmail / Live / OneDrive e Logs de IP',
                'campos' => [
                    ['name' => 'emails_alvos', 'label' => 'E-mail(s) Microsoft (@hotmail, @outlook, @live)', 'type' => 'textarea', 'rows' => 3, 'source' => 'emails', 'placeholder' => 'Ex: investigado@hotmail.com (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_olx' => [
                'subtitulo' => 'Dados Cadastrais de Anunciante, Telefone, CPF, IP de Publicação e Cartões na OLX',
                'campos' => [
                    ['name' => 'perfis_alvos', 'label' => 'URL do Perfil / Link ou Código do Anúncio na OLX', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis', 'placeholder' => 'Ex: https://www.olx.com.br/perfil/... ou link do anúncio fraudulento'],
                    ...$camposCadastroPadrao,
                ],
            ],

            // 3. MOBILIDADE & DELIVERY
            'oficio_uber_perfil' => [
                'subtitulo' => 'Dados Cadastrais de Passageiro/Motorista, Cartões, Veículos e Histórico na Uber',
                'campos' => $camposCadastroPadrao,
            ],
            'oficio_uber_gps' => [
                'subtitulo' => 'Identificação de Viagens, Motoristas e Passageiros por Coordenada Geográfica e Janela de Horário',
                'campos' => [
                    ['name' => 'endereco_alvo', 'label' => 'Endereço / Ponto de Referência do Local', 'type' => 'text', 'col' => 12, 'source' => 'end_fato', 'placeholder' => 'Preenchido automaticamente com o local do fato do BOE'],
                    ['name' => 'coordenadas_gps', 'label' => 'Coordenadas Geográficas (Latitude, Longitude) e Raio em Metros', 'type' => 'text', 'col' => 12, 'placeholder' => 'Ex: -7.750821, -37.639145 (Raio de 100 metros)'],
                    ['name' => 'data_hora_inicio', 'label' => 'Data e Hora Inicial (Horário Local)', 'type' => 'text', 'col' => 6, 'source' => 'data_hora_fato_inicio', 'placeholder' => 'Ex: 28/12/2026 às 08:00:00'],
                    ['name' => 'data_hora_fim', 'label' => 'Data e Hora Final (Horário Local)', 'type' => 'text', 'col' => 6, 'source' => 'data_hora_fato_fim', 'placeholder' => 'Ex: 28/12/2026 às 10:00:00'],
                ],
            ],
            'oficio_99_pop' => [
                'subtitulo' => 'Dados Cadastrais, Veículos, Cartões e Corridas (99, 99 Food e 99 Pay)',
                'campos' => $camposCadastroPadrao,
            ],
            'oficio_indriver' => [
                'subtitulo' => 'Dados Cadastrais de Passageiros e Motoristas, Veículos e Viagens na inDrive',
                'campos' => $camposCadastroPadrao,
            ],
            'oficio_ifood' => [
                'subtitulo' => 'Endereços de Entrega, Pedidos, Cartões, IP e Dados Cadastrais no iFood',
                'campos' => $camposCadastroPadrao,
            ],
            'oficio_rappi' => [
                'subtitulo' => 'Endereços de Entrega, Entregadores/Usuários, Cartões e Pedidos na Rappi',
                'campos' => $camposCadastroPadrao,
            ],
            'oficio_cttu_transito' => [
                'subtitulo' => 'Extrato de Passagem de Veículos em Radares, Lombadas Eletrônicas e Câmeras OCR',
                'campos' => [
                    ['name' => 'orgao_transito', 'label' => 'Órgão de Trânsito / Monitoramento Destinatário', 'type' => 'text', 'col' => 12, 'default' => 'Autarquia Municipal de Trânsito / CTTU / DER-PE / PRF', 'placeholder' => 'Ex: CTTU Recife, Secretaria de Defesa Social (Câmeras), PRF, DER-PE'],
                    ['name' => 'placas_alvos', 'label' => 'Placa(s) do(s) Veículo(s) Investigado(s)', 'type' => 'textarea', 'rows' => 2, 'source' => 'placas', 'placeholder' => 'Preenchido automaticamente se houver veículo no BOE, ou digite 1 placa por linha'],
                    ['name' => 'periodo_inicio', 'label' => 'Data/Hora Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Data/Hora Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],

            // 4. TELEFONIA, OPERADORAS & APOIO
            'oficio_operadora_ip_porta' => [
                'subtitulo' => 'Identificação de Assinante por IP + Porta Lógica de Origem + Timestamp UTC (CGNAT)',
                'campos' => [
                    ['name' => 'operadora_nome', 'label' => 'Operadora / Provedor de Conexão Destinatário', 'type' => 'text', 'col' => 12, 'placeholder' => 'Ex: CLARO S.A. / TELEFÔNICA VIVO / TIM S.A. / BRISANET TELECOMUNICAÇÕES'],
                    ['name' => 'conexoes_ip', 'label' => 'Registros de Conexão (Formato por linha: IP | Porta Lógica | Data e Hora UTC)', 'type' => 'textarea', 'rows' => 4, 'source' => 'conexoes_ip', 'placeholder' => "Ex:\n177.45.120.18 | 54321 | 20/12/2026 14:32:10 UTC\n177.45.120.18 | 54890 | 20/12/2026 15:10:05 UTC"],
                ],
            ],
            'oficio_linhas_por_cpf' => [
                'subtitulo' => 'Relação de Terminais Móveis, Fixos, Banda Larga, Selfie Biométrica e IMEIs por CPF',
                'campos' => [
                    ['name' => 'operadora_nome', 'label' => 'Operadoras Destinatárias', 'type' => 'text', 'col' => 12, 'default' => 'CLARO S.A., TIM S.A. e TELEFÔNICA BRASIL S.A. (VIVO)'],
                    ['name' => 'cpfs_alvos', 'label' => 'CPF(s) / CNPJ(s) Consultados', 'type' => 'textarea', 'rows' => 3, 'source' => 'cpfs', 'placeholder' => 'Preenchido automaticamente com o CPF do investigado do BOE (1 por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial do Vínculo', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final do Vínculo', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_aparelho_por_imei' => [
                'subtitulo' => 'Identificação de Terminais (Chips/Linhas), Titulares e Biometria que Operaram no IMEI',
                'campos' => [
                    ['name' => 'operadora_nome', 'label' => 'Operadoras Destinatárias', 'type' => 'text', 'col' => 12, 'default' => 'CLARO S.A., TIM S.A. e TELEFÔNICA BRASIL S.A. (VIVO)'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) do(s) Aparelho(s) Celular(es) (15 dígitos)', 'type' => 'textarea', 'rows' => 3, 'source' => 'imeis', 'placeholder' => 'Preenchido automaticamente dos celulares do BOE, ou informe 1 IMEI por linha'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial de Tráfego', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final de Tráfego', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_dados_terminais' => [
                'subtitulo' => 'Qualificação Cadastral Completa do Titular, Selfie Biométrica e IMEIs por Número Telefônico',
                'campos' => [
                    ['name' => 'operadora_nome', 'label' => 'Operadora Destinatária', 'type' => 'text', 'col' => 12, 'default' => 'CLARO S.A. / TIM S.A. / TELEFÔNICA BRASIL S.A. (VIVO)'],
                    ['name' => 'telefones_alvos', 'label' => 'Terminal(is) Telefônico(s) Alvo(s) (com DDD)', 'type' => 'textarea', 'rows' => 3, 'source' => 'telefones', 'placeholder' => 'Ex: (87) 99999-8888 (um por linha)'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_consulta_imei' => [
                'subtitulo' => 'Consulta de Segundo Slot IMEI (Dual SIM) e Histórico Cadastral do Aparelho',
                'campos' => [
                    ['name' => 'operadora_nome', 'label' => 'Destinatário (Operadoras / Fabricante)', 'type' => 'text', 'col' => 12, 'default' => 'CLARO S.A., TIM S.A. e TELEFÔNICA BRASIL S.A. (VIVO)'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) Conhecido(s) do(s) Aparelho(s)', 'type' => 'textarea', 'rows' => 3, 'source' => 'imeis', 'placeholder' => 'Preenchido automaticamente do módulo de Celulares do BOE'],
                ],
            ],
            'oficio_neoenergia' => [
                'subtitulo' => 'Titularidade de Conta Contrato, Endereço de Instalação, Medidor e Coordenadas do Poste',
                'campos' => [
                    ['name' => 'cpfs_alvos', 'label' => 'CPF(s) / CNPJ(s) Pesquisados', 'type' => 'textarea', 'rows' => 2, 'source' => 'cpfs'],
                    ['name' => 'endereco_alvo', 'label' => 'Endereço do Imóvel ou Conta Contrato (Opcional)', 'type' => 'text', 'col' => 12, 'placeholder' => 'Informe se desejar consultar um endereço ou conta contrato específica'],
                ],
            ],
            'oficio_companhia_aerea' => [
                'subtitulo' => 'Reservas, Bilhetes Emitidos, Check-in, Assentos, Cartões e Trajetos Aéreos',
                'campos' => [
                    ['name' => 'empresa_alvo', 'label' => 'Companhias Aéreas Destinatárias', 'type' => 'text', 'col' => 12, 'default' => 'LATAM AIRLINES BRASIL, GOL LINHAS AÉREAS S.A. e AZUL LINHAS AÉREAS BRASILEIRAS S.A.'],
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_farmacias' => [
                'subtitulo' => 'Histórico de Compras Vinculadas a CPF, Endereços de Entrega e Lojas Físicas',
                'campos' => [
                    ['name' => 'empresa_alvo', 'label' => 'Rede(s) de Farmácias Destinatária(s)', 'type' => 'text', 'col' => 12, 'default' => 'EMPREENDIMENTOS PAGUE MENOS S.A., RAIA DROGASIL S.A. e DROGARIA SÃO PAULO'],
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_transportadoras' => [
                'subtitulo' => 'Rastreamento de Encomendas, Remetentes, Destinatários e Comprovantes de Entrega',
                'campos' => [
                    ['name' => 'empresa_alvo', 'label' => 'Transportadora / Operador Logístico Destinatário', 'type' => 'text', 'col' => 12, 'default' => 'EMPRESA BRASILEIRA DE CORREIOS E TELÉGRAFOS (ECT) / JADLOG LOGÍSTICA S.A.'],
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_hoteis_fnrh' => [
                'subtitulo' => 'Fichas Nacionais de Registro de Hóspedes (SNRHos / FNRH), Check-in/Out e Acompanhantes',
                'campos' => [
                    ['name' => 'hospedes_alvos', 'label' => 'Hóspede(s) Investigado(s) (Nome Completo e CPF - um por linha)', 'type' => 'textarea', 'rows' => 3, 'source' => 'hospedes', 'placeholder' => 'Preenchido automaticamente com Nome e CPF do investigado do BOE'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial da Hospedagem', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final da Hospedagem', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],

            // 5. REPRESENTAÇÕES JUDICIAIS AO JUIZ
            'rep_quebra_telematica_meta' => [
                'subtitulo' => 'Representação Cautelar ao Juízo por Quebra Telemática Integral (Facebook / Instagram)',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) / URL(s) / ID(s) Alvo no Instagram ou Facebook', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis', 'placeholder' => 'Ex: @perfil_alvo ou https://www.instagram.com/perfil_alvo'],
                    ['name' => 'periodo_inicio', 'label' => 'Quebra a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Até', 'type' => 'text', 'col' => 6, 'default' => 'a data do efetivo fornecimento'],
                ],
            ],
            'rep_quebra_telematica_whatsapp' => [
                'subtitulo' => 'Representação Cautelar por Afastamento de Sigilo e Fluxo Telemático no WhatsApp',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Conta(s) WhatsApp / Linha(s) Alvo (com DDI +55 e DDD)', 'type' => 'textarea', 'rows' => 2, 'source' => 'telefones', 'placeholder' => 'Ex: +55 (87) 99999-8888'],
                    ['name' => 'periodo_inicio', 'label' => 'Dados Pretéritos a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Prazo de Fluxo Cautelar', 'type' => 'text', 'col' => 6, 'default' => '15 (quinze) dias'],
                ],
            ],
            'rep_quebra_telematica_google' => [
                'subtitulo' => 'Representação Cautelar por Quebra de Sigilo de Gmail, Google Fotos, Drive, Maps e Pay',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Google / Gmail Alvo (ou IMEI vinculado)', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails', 'placeholder' => 'Ex: investigado@gmail.com'],
                    ['name' => 'periodo_inicio', 'label' => 'Quebra a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Até', 'type' => 'text', 'col' => 6, 'default' => 'a data do efetivo fornecimento'],
                ],
            ],
            'rep_quebra_telematica_apple' => [
                'subtitulo' => 'Representação Cautelar por Quebra Integral de iCloud, Fotos, Backups, Notas e Localização',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'emails_alvos', 'label' => 'Apple ID(s) / E-mail(s) iCloud / Person ID ou IMEI', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails_ou_imeis', 'placeholder' => 'Ex: alvo@icloud.com'],
                    ['name' => 'periodo_inicio', 'label' => 'Quebra a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Até', 'type' => 'text', 'col' => 6, 'default' => 'a data do efetivo fornecimento'],
                ],
            ],
            'rep_quebra_extrato_reverso' => [
                'subtitulo' => 'Representação por Quebra de Bilhetagem / Extrato Reverso e ERBs de Terminais e IMEIs',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Terminal(is) Telefônico(s) Investigado(s)', 'type' => 'textarea', 'rows' => 2, 'source' => 'telefones'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) Vinculado(s) (Opcional)', 'type' => 'textarea', 'rows' => 2, 'source' => 'imeis'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'rep_quebra_erbs' => [
                'subtitulo' => 'Representação por Quebra de Registros de Estações Rádio-Base (ERBs) no Local e Horário do Fato',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'endereco_alvo', 'label' => 'Local do Crime / Endereço de Abrangência das ERBs', 'type' => 'text', 'col' => 6, 'source' => 'end_fato'],
                    ['name' => 'coordenadas_gps', 'label' => 'Coordenadas Geográficas (Latitude, Longitude)', 'type' => 'text', 'col' => 6, 'placeholder' => 'Ex: -7.750821, -37.639145'],
                    ['name' => 'data_hora_inicio', 'label' => 'Data e Hora de Início da Varredura', 'type' => 'text', 'col' => 6, 'source' => 'data_hora_fato_inicio', 'placeholder' => 'Ex: 28/12/2026 às 07:30:00'],
                    ['name' => 'data_hora_fim', 'label' => 'Data e Hora de Término da Varredura', 'type' => 'text', 'col' => 6, 'source' => 'data_hora_fato_fim', 'placeholder' => 'Ex: 28/12/2026 às 09:30:00'],
                ],
            ],
            'rep_interceptacao_telefonica' => [
                'subtitulo' => 'Representação Cautelar por Interceptação Telefônica e Telemática (Lei nº 9.296/96 - Guardião)',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Terminal(is) a Interceptar', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'telefones'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) a Interceptar', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'imeis'],
                    ['name' => 'cpfs_alvos', 'label' => 'Alvo(s) / CPF(s) Qualificados', 'type' => 'text', 'col' => 12, 'source' => 'hospedes'],
                ],
            ],
            'rep_uber' => [
                'subtitulo' => 'Representação Cautelar por Afastamento de Sigilo de Viagens, Rotas GPS e Contas na Uber',
                'campos' => [
                    ...$camposRepHeader,
                    ...$camposCadastroPadrao,
                ],
            ],
            'rep_99_pop' => [
                'subtitulo' => 'Representação Cautelar por Afastamento de Sigilo de Viagens, Rotas GPS e Contas na 99',
                'campos' => [
                    ...$camposRepHeader,
                    ...$camposCadastroPadrao,
                ],
            ],
            'rep_twitter' => [
                'subtitulo' => 'Representação Cautelar por Quebra de Sigilo de Perfis, Logs IP e Geolocalização no X / Twitter',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) / @Username ou URL no X (Twitter)', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis', 'placeholder' => 'Ex: @perfil_alvo ou https://x.com/perfil_alvo'],
                    ['name' => 'periodo_inicio', 'label' => 'Quebra a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Até', 'type' => 'text', 'col' => 6, 'default' => 'a data do efetivo fornecimento'],
                ],
            ],
            'rep_microsoft' => [
                'subtitulo' => 'Representação Cautelar por Quebra de Contas Microsoft (Outlook / Hotmail / OneDrive)',
                'campos' => [
                    ...$camposRepHeader,
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Microsoft (@hotmail, @outlook, @live)', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails'],
                    ['name' => 'periodo_inicio', 'label' => 'Quebra a partir de', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Até', 'type' => 'text', 'col' => 6, 'default' => 'a data do efetivo fornecimento'],
                ],
            ],
            'rep_fundamentacao_juridica' => [
                'subtitulo' => 'Peça-Base Completa com Doutrina e Jurisprudência para Quebra Telefônica e Telemática',
                'campos' => $camposRepHeader,
            ],

            // 6. OFÍCIOS DE CUMPRIMENTO DE DECISÃO JUDICIAL
            'oficio_judicial_meta' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Meta Platforms (Facebook / Instagram)',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) / URL(s) / ID(s) Objeto da Ordem Judicial', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Determinado (Início)', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_whatsapp' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — WhatsApp LLC',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Conta(s) WhatsApp / Linha(s) Objeto da Ordem Judicial', 'type' => 'textarea', 'rows' => 2, 'source' => 'telefones'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Determinado (Início)', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_google' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Google LLC',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Google / Gmail Objeto da Ordem Judicial', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Determinado (Início)', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_apple' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Apple Computer Brasil',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'emails_alvos', 'label' => 'Apple ID(s) / E-mail(s) iCloud / IMEI Objeto da Ordem Judicial', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails_ou_imeis'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Determinado (Início)', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_extrato_reverso' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Extrato Reverso e ERBs',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Terminal(is) Objeto da Ordem', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'telefones'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) Objeto da Ordem', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'imeis'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'source' => 'periodo_fim'],
                ],
            ],
            'oficio_judicial_uber' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Uber Technologies',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_judicial_99' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — 99 Tecnologia Ltda.',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ...$camposCadastroPadrao,
                ],
            ],
            'oficio_judicial_twitter' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — X / Twitter',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'perfis_alvos', 'label' => 'Perfil(is) / URL(s) no X (Twitter)', 'type' => 'textarea', 'rows' => 2, 'source' => 'perfis'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_microsoft' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Decisão Judicial — Microsoft Corporation',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'emails_alvos', 'label' => 'Conta(s) Microsoft Objeto da Ordem Judicial', 'type' => 'textarea', 'rows' => 2, 'source' => 'emails'],
                    ['name' => 'periodo_inicio', 'label' => 'Período Inicial', 'type' => 'text', 'col' => 6, 'source' => 'periodo_inicio'],
                    ['name' => 'periodo_fim', 'label' => 'Período Final', 'type' => 'text', 'col' => 6, 'default' => 'até a data do efetivo fornecimento'],
                ],
            ],
            'oficio_judicial_interceptacao' => [
                'subtitulo' => 'Ofício / Mandado de Cumprimento de Interceptação Telefônica e Telemática (Guardião)',
                'campos' => [
                    ...$camposJudiciaisHeader,
                    ['name' => 'telefones_alvos', 'label' => 'Terminal(is) Interceptado(s)', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'telefones'],
                    ['name' => 'imeis_alvos', 'label' => 'IMEI(s) Interceptado(s)', 'type' => 'textarea', 'rows' => 2, 'col' => 6, 'source' => 'imeis'],
                    ['name' => 'cpfs_alvos', 'label' => 'Alvo(s) / CPF(s)', 'type' => 'text', 'col' => 12, 'source' => 'hospedes'],
                ],
            ],
            'termo_autorizacao_celular' => [
                'subtitulo' => 'Consentimento Formal do Titular/Possuidor para Extração Forense de Dados (Cellebrite / UFED)',
                'campos' => [
                    ['name' => 'autorizador_pessoa_idx', 'label' => 'Selecionar Envolvido do BOE (Preenche qualificação civil automaticamente)', 'type' => 'select_pessoa_boe', 'col' => 12],
                    ['name' => 'autorizador_nome', 'label' => 'Nome Completo do(a) Autorizador(a)', 'type' => 'text', 'col' => 7, 'source' => 'autorizador_nome', 'placeholder' => 'Nome completo de quem autoriza a perícia/extração'],
                    ['name' => 'autorizador_documento', 'label' => 'CPF / RG', 'type' => 'text', 'col' => 5, 'source' => 'autorizador_doc', 'placeholder' => 'Ex: CPF 000.000.000-00 / RG ...'],
                    ['name' => 'autorizador_endereco', 'label' => 'Endereço Residencial (Opcional)', 'type' => 'text', 'col' => 12, 'source' => 'autorizador_end', 'placeholder' => 'Logradouro, nº, Bairro, Cidade/UF'],
                    ['name' => 'dispositivo_eletronico', 'label' => 'Dispositivo(s) Eletrônico(s) Autorizado(s) (Marca, Modelo, Cor, Linha e IMEI)', 'type' => 'textarea', 'rows' => 2, 'col' => 12, 'source' => 'dispositivo_celular', 'placeholder' => 'Ex: 01 (um) aparelho celular Apple iPhone 13, cor preta, IMEI 351234567890123, linha (87) 99999-8888'],
                ],
            ],
        ];
    }
}
