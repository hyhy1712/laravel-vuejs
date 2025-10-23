<?php

return [
    'import_chunk_size' => env('AI_ANALYSIS_IMPORT_CHUNK_SIZE', 1000),
    'task_result_batch_size' => env('AI_ANALYSIS_TASK_RESULT_BATCH_SIZE', 500),
    'kafka_brokers' => env('AI_ANALYSIS_KAFKA_BROKERS'),
    'kafka_group_id' => env('AI_ANALYSIS_KAFKA_GROUP_ID', 'sale_portal_ai_analysis_group'),
    'kafka_topics' => [
        'customer_personal_l5_l6' => [
            'consumer' => env('AI_ANALYSIS_KAFKA_TOPICS_CUSTOMER_PERSONAL_L5_L6_CONSUMER', 'parent_analysis_l5l6_results'),
            'producer' => env('AI_ANALYSIS_KAFKA_TOPICS_CUSTOMER_PERSONAL_L5_L6_PRODUCER', 'parent_analysis_l5l6_input'),
        ],
        'qc_sale_book' => [
            'consumer' => env('AI_ANALYSIS_KAFKA_TOPICS_QC_SALE_BOOK_CONSUMER', 'qc_salebook_results'),
            'producer' => env('AI_ANALYSIS_KAFKA_TOPICS_QC_SALE_BOOK_PRODUCER', 'qc_salebook_input'),
        ],
        'ai_qc_telemarketing' => [
            'consumer' => env('AI_ANALYSIS_KAFKA_TOPICS_AI_QC_TELEMARKETING_CONSUMER', 'qc_loc_tutor_results'),
            'producer' => env('AI_ANALYSIS_KAFKA_TOPICS_AI_QC_TELEMARKETING_PRODUCER', 'qc_loc_tutor_input'),
        ]
    ]
];
