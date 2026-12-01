<?php

namespace App\Services;

use ZipArchive;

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
}
