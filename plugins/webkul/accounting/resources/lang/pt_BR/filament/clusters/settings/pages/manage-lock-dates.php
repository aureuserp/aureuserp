<?php

return [
    'title' => 'Gerenciar datas de bloqueio',

    'form' => [
        'period-lock-date' => [
            'label'       => 'Data de bloqueio dos lançamentos',
            'helper-text' => 'Somente usuários autorizados a gerenciar as datas de bloqueio podem lançar, voltar para rascunho, cancelar ou estornar lançamentos com data igual ou anterior a esta.',
        ],

        'fiscalyear-lock-date' => [
            'label'       => 'Data de bloqueio para todos os usuários',
            'helper-text' => 'Nenhum usuário, nem mesmo os autorizados a gerenciar as datas de bloqueio, pode lançar, voltar para rascunho, cancelar ou estornar lançamentos com data igual ou anterior a esta.',
        ],

        'actions' => [
            'save' => 'Salvar',
        ],
    ],

    'notification' => [
        'title' => 'Datas de bloqueio salvas',
    ],
];
