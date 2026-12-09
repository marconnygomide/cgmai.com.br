<?php

declare(strict_types=1);

// Textos em inglês.
return [
    'html_lang' => 'en',
    'og_locale' => 'en_US',
    'home' => '/en/',
    'privacy_url' => '/en/privacy.php',
    'meta' => [
        'title' => 'CGM AI — Artificial intelligence for business',
        'description' => 'AI agents, MCP, RAG and automated customer service on WhatsApp and Instagram. CGM AI puts artificial intelligence to work for your business.',
        'og_description' => 'AI agents, MCP, RAG and automated customer service on WhatsApp and Instagram.',
    ],
    'menu' => ['agents' => 'Agents', 'mcp' => 'MCP', 'rag' => 'RAG', 'atendimento' => 'Customer service', 'contato' => 'Contact'],
    'menu_open' => 'Open menu',
    'home_label' => 'CGM AI — home',
    'whatsapp' => 'WhatsApp',
    'hero' => [
        'eyebrow' => 'Agents • MCP • RAG • WhatsApp • Instagram',
        'title_1' => 'Artificial intelligence that ',
        'title_2' => 'works for your business',
        'text' => 'We automate tasks, connect AI to your systems and documents, and answer your customers in seconds. Less repetitive work, more time for what drives results.',
        'cta' => 'Contact us',
        'cta_whatsapp' => 'Message us on WhatsApp',
    ],
    'servicos' => [
        [
            'id' => 'agents',
            'eyebrow' => 'AI agents',
            'titulo' => 'A digital employee that never stops, never forgets and never complains.',
            'paragrafos' => [
                'An AI agent is an assistant that carries out tasks from start to finish: it reads emails, checks systems, fills in records, builds reports and notifies whoever needs to know. You decide what it is allowed to do; it does it, every day, the same way.',
                'Your team hands the repetitive work to the agent and focuses on what truly needs people: customers, negotiation and decisions.',
            ],
            'beneficios' => [
                'Hours of manual work given back to your team',
                'Fewer typing errors and less rework',
                'Processes that run around the clock, weekends included',
                'Clear rules on what the agent can and cannot do',
            ],
            'imagem' => 'agents.svg',
            'alt' => 'AI agent coordinating emails, calendar, orders and reports',
        ],
        [
            'id' => 'mcp',
            'eyebrow' => 'MCP — AI connected to your systems',
            'titulo' => 'AI that knows your company’s numbers, not just the internet.',
            'paragrafos' => [
                'MCP is the secure bridge between assistants such as Claude, ChatGPT and Gemini and the systems you already use: ERP, CRM, spreadsheets and databases. Instead of copying and pasting information, you ask, and the AI queries the right source.',
                '“How much did we sell this month in the South region?” gets an answer in seconds, from the official data, with no waiting for a report.',
            ],
            'beneficios' => [
                'Faster decisions based on up-to-date data',
                'Builds on the systems your company already has',
                'Controlled access: each person sees only what they should',
                'No lock-in to a single AI tool',
            ],
            'imagem' => 'mcp.svg',
            'alt' => 'AI connected to a database, spreadsheets, ERP and CRM',
        ],
        [
            'id' => 'rag',
            'eyebrow' => 'RAG — company knowledge one question away',
            'titulo' => 'Everything in your documents, answered in seconds.',
            'paragrafos' => [
                'Manuals, contracts, policies, proposals and procedures tend to sit in folders few people ever open. With RAG, the AI reads that library and answers questions, citing the document each answer came from.',
                'Knowledge no longer depends on whoever “knows where it is”: it becomes available to the whole team, including the newest hire.',
            ],
            'beneficios' => [
                'Answers with their source, easy to verify',
                'Faster onboarding for new staff',
                'Your documents stay inside your company',
                'A record of who asked what, for auditing',
            ],
            'imagem' => 'rag.svg',
            'alt' => 'Documents feeding a search that answers and cites its source',
        ],
        [
            'id' => 'atendimento',
            'eyebrow' => 'Automated customer service',
            'titulo' => 'Your customers on WhatsApp and Instagram, answered right away, any time.',
            'paragrafos' => [
                'People who send a message want an answer now. An AI assistant answers questions, gives prices and opening hours, books appointments, qualifies leads and hands the conversation to your team when it needs a person.',
                'It speaks in your brand’s voice and uses only the information you approve. No customer waits until Monday.',
            ],
            'beneficios' => [
                'Service 24 hours a day, 7 days a week',
                'Fewer customers lost to slow replies',
                'A team focused on the conversations that close deals',
                'Smooth handoff to a human when needed',
            ],
            'imagem' => 'atendimento.svg',
            'alt' => 'Automated conversations on WhatsApp and Instagram',
        ],
    ],
    'processo' => [
        'eyebrow' => 'How we work',
        'titulo' => 'From first conversation to results, with no leap in the dark.',
        'etapas' => [
            ['Assessment', 'We learn how your operation works and point out where AI pays off fastest.'],
            ['Pilot', 'We run a solution on a small scale and measure the results with you.'],
            ['Production', 'Once the results are proven, we scale up, train your team and stay alongside you.'],
        ],
    ],
    'contato' => [
        'eyebrow' => 'Contact',
        'titulo' => 'Shall we talk about what AI can do for your business?',
        'texto' => 'Tell us a little about your challenge. We reply within one business day.',
        'nome' => 'Name', 'empresa' => 'Company', 'email' => 'Email', 'telefone' => 'Phone',
        'servico' => 'Service of interest', 'selecione' => 'Select…', 'mensagem' => 'Message',
        'consentimento_1' => 'I agree that CGM AI may use this information only to reply to my message, as described in the ',
        'consentimento_link' => 'privacy policy',
        'enviar' => 'Send message',
        'servicos' => [
            'agents' => 'AI agents',
            'mcp' => 'MCP — AI connected to your systems',
            'rag' => 'RAG — AI with your company’s knowledge',
            'atendimento' => 'Automated WhatsApp/Instagram service',
            'outro' => 'Something else',
        ],
    ],
    'form' => [
        'sucesso' => 'Message sent! We will get back to you soon.',
        'sessao' => 'Your session expired. Please check your details and send again.',
        'limite' => 'Too many messages in a short time. Please try again later or reach us on WhatsApp.',
        'confira' => 'Please check the highlighted fields.',
        'falha' => 'We could not send your message right now. Please try again or reach us on WhatsApp.',
        'erros' => [
            'nome' => 'Please enter your name (2 to 100 characters).',
            'empresa' => 'Company name can be up to 100 characters.',
            'email' => 'Please enter a valid email address.',
            'telefone' => 'Phone can be up to 30 characters.',
            'servico' => 'Please choose a service of interest.',
            'mensagem' => 'Please write your message (10 to 5000 characters).',
            'consentimento' => 'Please agree to the use of your data so we can reply.',
            'spam' => 'Your message could not be sent.',
        ],
    ],
    'footer' => [
        'brasil' => 'Brazil', 'eua' => 'United States', 'contato' => 'Contact',
        'privacidade' => 'Privacy policy', 'direitos' => 'All rights reserved.',
        'whatsapp_label' => 'Chat on WhatsApp',
    ],
    'privacy' => [
        'title' => 'Privacy policy — CGM AI',
        'h1' => 'Privacy policy',
        'intro' => 'This policy explains how CGM AI handles the information sent through this website’s contact form, in compliance with Brazil’s General Data Protection Law (LGPD, Law No. 13,709/2018).',
        'secoes' => [
            ['What we collect', 'Name, company, email, phone, service of interest and the message you write. We use no tracking or advertising cookies; the site uses only a technical session cookie required for form security.'],
            ['How we use it', 'Only to reply to your message and, if you wish, to continue the business conversation. We do not sell or share your data with third parties for marketing.'],
            ['How long we keep it', 'Your message is sent to our mailbox and is not stored on the website. We keep the conversation for as long as needed to serve you.'],
        ],
        'direitos_titulo' => 'Your rights',
        'direitos' => 'You may request access to, correction of or deletion of your data at any time by emailing',
        'voltar' => 'Back to home',
    ],
];
