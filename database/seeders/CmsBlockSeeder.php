<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsBlock;

class CmsBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing blocks
        CmsBlock::truncate();

        // Define blocks from components.js
        $blocks = [
            [
                'name' => 'hero_home',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'popup',
                            'type' => 'select',
                            'options' => [
                                [
                                    'value' => 'yes',
                                    'label' => 'Yes',
                                ],
                                [
                                    'value' => 'no',
                                    'label' => 'No',
                                ],
                            ],
                        ],
                        [
                            'name' => 'slides',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'image',
                                    'type' => 'image',
                                    'placeholder' => '1840 * 800',
                                ],
                                [
                                    'name' => 'video_link',
                                    'type' => 'text',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'popup',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'label',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'cta_button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'cta_button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'client_counter',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'client_avatars',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'avatar',
                                    'type' => 'image',
                                    'placeholder' => 'Client avatar image',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'pathway_section',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'description',
                                    'type' => 'textarea',
                                ],
                                [
                                    'name' => 'icon',
                                    'type' => 'image',
                                    'placeholder' => 'Pathway icon',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'fifty_fifty',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'textarea',
                                ],
                                [
                                    'name' => 'description',
                                    'type' => 'textarea',
                                ],
                                [
                                    'name' => 'list',
                                    'type' => 'richtext',
                                ],
                                [
                                    'name' => 'image',
                                    'type' => 'image',
                                    'placeholder' => '762 * 504',
                                ],
                                [
                                    'name' => 'button_text',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'button_link',
                                    'type' => 'text',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'welcome_section',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'description',
                                    'type' => 'textarea',
                                ],
                                [
                                    'name' => 'button_text',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'button_link',
                                    'type' => 'text',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'who_we_are',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'image',
                                    'type' => 'image',
                                    'placeholder' => '445 * 284',
                                ],
                                [
                                    'name' => 'icon',
                                    'type' => 'image',
                                    'placeholder' => '',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'eligibility_section',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'background_image',
                            'type' => 'image',
                            'placeholder' => '1840 * 716',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'description',
                                    'type' => 'textarea',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'step_by_step',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'icon',
                                    'type' => 'image',
                                    'placeholder' => 'Step icon',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'why_us',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'background_image',
                            'type' => 'image',
                            'placeholder' => '1840 * 719',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'subtitle',
                                    'type' => 'textarea',
                                ],
                                [
                                    'name' => 'icon',
                                    'type' => 'image',
                                    'placeholder' => 'Feature icon',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'why_canada',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'title',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'Image',
                                    'type' => 'image',
                                    'placeholder' => '336 * 289',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'happy_clients',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'avatar',
                                    'type' => 'image',
                                    'placeholder' => 'Client avatar',
                                ],
                                [
                                    'name' => 'name',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'country',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'review',
                                    'type' => 'textarea',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'news',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'button_text',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'button_link',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'load_more_text',
                            'type' => 'text',
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'processing_time',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'description',
                            'type' => 'textarea',
                        ],
                        [
                            'name' => 'subtitle',
                            'type' => 'text',
                        ],
                    ]
                ]),
                'active' => true,
            ],
            [
                'name' => 'cta_section',
                'fields' => json_encode([
                    'fields' => [
                        [
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'name' => 'background_image',
                            'type' => 'image',
                            'placeholder' => '1840 * 1190',
                        ],
                        [
                            'name' => 'items',
                            'type' => 'complex',
                            'fields' => [
                                [
                                    'name' => 'button_text',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'button_link',
                                    'type' => 'text',
                                ],
                                [
                                    'name' => 'button_class',
                                    'type' => 'text',
                                ],
                            ],
                        ],
                    ]
                ]),
                'active' => true,
            ],
        ];

        // Insert blocks
        foreach ($blocks as $block) {
            CmsBlock::create($block);
        }
    }
}
