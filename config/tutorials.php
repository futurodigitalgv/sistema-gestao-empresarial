<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Vídeos Tutoriais
    |--------------------------------------------------------------------------
    |
    | Configuração dos vídeos tutoriais organizados por categoria
    | Substitua VIDEO_ID_X pelos IDs reais dos seus vídeos do YouTube
    |
    */

    'categories' => [
        'cadastro' => [
            'title' => 'Cadastro de Credencial',
            'icon' => 'fas fa-user-plus',
            'order' => 1,
            'videos' => [
                [
                    'id' => 'l28OVN5xl34',
                    'title' => 'Como cadastrar uma credencial',
                    'description' => 'Aprenda a criar sua empresa no sistema',
                    'duration' => '3:45'
                ]
            ]
        ],
        
        'usuarios' => [
            'title' => 'Cadastro de Usuários',
            'icon' => 'fas fa-users-cog',
            'order' => 2,
            'videos' => [
                [
                    'id' => 'q1_UQInI4nA',
                    'title' => 'Cadastrando usuários',
                    'description' => 'Como adicionar usuários ao sistema',
                    'duration' => '2:45'
                ]
            ]
        ],
        
        'fornecedores' => [
            'title' => 'Cadastro de Fornecedores',
            'icon' => 'fas fa-truck',
            'order' => 3,
            'videos' => [
                [
                    'id' => 'e0GN3zDol30',
                    'title' => 'Cadastrando fornecedores',
                    'description' => 'Como adicionar fornecedores ao sistema',
                    'duration' => '2:30'
                ]
            ]
        ],
        
        'produtos' => [
            'title' => 'Cadastro de Produtos',
            'icon' => 'fas fa-boxes',
            'order' => 4,
            'videos' => [
                [
                    'id' => 'KvLANoXTXjk',
                    'title' => 'Cadastro de produtos',
                    'description' => 'Como adicionar produtos ao sistema',
                    'duration' => '3:20'
                ]
            ]
        ],
        
        'clientes' => [
            'title' => 'Cadastro de Clientes',
            'icon' => 'fas fa-users',
            'order' => 5,
            'videos' => [
                [
                    'id' => 'oLjMNzIXWTw',
                    'title' => 'Cadastro de clientes',
                    'description' => 'Como cadastrar e gerenciar clientes',
                    'duration' => '3:10'
                ]
            ]
        ],
        
        'vendas_sem_nfe' => [
            'title' => 'Vendas sem NFe',
            'icon' => 'fas fa-shopping-cart',
            'order' => 6,
            'videos' => [
                [
                    'id' => 'jlBlAI3b3Vk',
                    'title' => 'Realizando uma venda simples',
                    'description' => 'Passo a passo para vendas sem NFe',
                    'duration' => '4:20'
                ]
            ]
        ],
        
        'vendas_com_nfe' => [
            'title' => 'Vendas com NFe',
            'icon' => 'fas fa-file-invoice-dollar',
            'order' => 7,
            'videos' => [
                [
                    'id' => 'txilOGqe-5o',
                    'title' => 'Realizando venda com NFe',
                    'description' => 'Passo a passo para vendas com NFe',
                    'duration' => '5:30'
                ]
            ]
        ],
        
        'ordem_servico' => [
            'title' => 'Ordem de Serviço',
            'icon' => 'fas fa-tools',
            'order' => 8,
            'videos' => [
                [
                    'id' => '8CegO3qwhwI',
                    'title' => 'Criando ordem de serviço',
                    'description' => 'Como criar e gerenciar ordens de serviço',
                    'duration' => '4:00'
                ]
            ]
        ],
        
        'relatorios' => [
            'title' => 'Relatórios',
            'icon' => 'fas fa-chart-bar',
            'order' => 9,
            'videos' => [
                [
                    'id' => '1lm8gQ7KJ8w',
                    'title' => 'Relatório de vendas',
                    'description' => 'Como gerar e analisar relatórios de vendas',
                    'duration' => '4:00'
                ]
            ]
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Configurações Gerais
    |--------------------------------------------------------------------------
    */
    
    'modal_title' => 'Vídeos Tutoriais',
    'button_text' => 'Vídeos Tutoriais',
    'button_icon' => 'fas fa-play-circle',
    
    /*
    |--------------------------------------------------------------------------
    | Estilo do Modal
    |--------------------------------------------------------------------------
    */
    
    'modal_style' => [
        'width' => '90%',
        'max_width' => '800px',
        'max_height' => '80vh',
        'background_color' => '#3b82f6',
        'text_color' => '#ffffff'
    ]
]; 