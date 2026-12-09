<?php

declare(strict_types=1);

// Textos dos blocos de serviço — escritos para quem decide a compra.
return [
    [
        'id' => 'agents',
        'eyebrow' => 'Agentes de IA',
        'titulo' => 'Um funcionário digital que não para, não esquece e não reclama.',
        'paragrafos' => [
            'Um agente de IA é um assistente que executa tarefas de ponta a ponta: lê e-mails, consulta sistemas, preenche cadastros, monta relatórios e avisa quem precisa ser avisado. Você define o que ele pode fazer; ele faz, todos os dias, no mesmo padrão.',
            'Sua equipe deixa o trabalho repetitivo para o agente e passa a cuidar do que realmente exige gente: clientes, negociação e decisão.',
        ],
        'beneficios' => [
            'Horas de trabalho manual devolvidas à equipe',
            'Menos erros de digitação e retrabalho',
            'Processos que rodam 24 horas, inclusive fins de semana',
            'Regras claras sobre o que o agente pode ou não fazer',
        ],
        'imagem' => 'agents.svg',
        'alt' => 'Agente de IA coordenando e-mails, agenda, pedidos e relatórios',
    ],
    [
        'id' => 'mcp',
        'eyebrow' => 'MCP — IA conectada aos seus sistemas',
        'titulo' => 'A IA que conhece os números da sua empresa, não só a internet.',
        'paragrafos' => [
            'O MCP é a ponte segura entre assistentes como Claude, ChatGPT e Gemini e os sistemas que você já usa: ERP, CRM, planilhas e bancos de dados. Em vez de copiar e colar informação, você pergunta e a IA consulta a fonte certa.',
            '"Quanto vendemos este mês na regional Sul?" passa a ter resposta em segundos, com o dado oficial, sem esperar relatório.',
        ],
        'beneficios' => [
            'Decisões mais rápidas, com dados atualizados',
            'Aproveita os sistemas que a empresa já tem',
            'Acesso controlado: cada pessoa vê só o que pode ver',
            'Sem depender de uma única ferramenta de IA',
        ],
        'imagem' => 'mcp.svg',
        'alt' => 'IA conectada a banco de dados, planilhas, ERP e CRM',
    ],
    [
        'id' => 'rag',
        'eyebrow' => 'RAG — o conhecimento da empresa ao alcance de uma pergunta',
        'titulo' => 'Tudo o que está nos seus documentos, respondido em segundos.',
        'paragrafos' => [
            'Manuais, contratos, normas, propostas e procedimentos costumam ficar espalhados em pastas que pouca gente consulta. Com RAG, a IA lê esse acervo e responde perguntas citando de qual documento tirou a informação.',
            'O conhecimento deixa de depender de quem "sabe onde está" e passa a estar disponível para toda a equipe, inclusive para quem acabou de chegar.',
        ],
        'beneficios' => [
            'Respostas com a fonte indicada, fáceis de conferir',
            'Treinamento de novos colaboradores mais rápido',
            'Seus documentos continuam dentro da empresa',
            'Registro de quem perguntou o quê, para auditoria',
        ],
        'imagem' => 'rag.svg',
        'alt' => 'Documentos alimentando uma busca que responde citando a fonte',
    ],
    [
        'id' => 'atendimento',
        'eyebrow' => 'Atendimento automático',
        'titulo' => 'Seu cliente no WhatsApp e no Instagram, atendido na hora, a qualquer hora.',
        'paragrafos' => [
            'Quem manda mensagem quer resposta agora. Um atendente de IA responde dúvidas, informa preços e horários, agenda, qualifica o interesse e encaminha para a sua equipe quando a conversa pede uma pessoa.',
            'Ele fala no tom da sua marca e usa as informações que você aprovar. Nenhum cliente fica esperando até segunda-feira.',
        ],
        'beneficios' => [
            'Atendimento 24 horas, 7 dias por semana',
            'Menos clientes perdidos por demora na resposta',
            'Equipe focada nas conversas que fecham negócio',
            'Passagem suave para um humano quando necessário',
        ],
        'imagem' => 'atendimento.svg',
        'alt' => 'Conversas automáticas no WhatsApp e no Instagram',
    ],
];
