<?php

namespace App\Providers;

use App\Shortcodes\Block_Render;
use Illuminate\Support\ServiceProvider;
use Webwizo\Shortcodes\Facades\Shortcode;
use App\Shortcodes\PathwaySectionShortcode;
use App\Shortcodes\WelcomeSectionShortcode;
use App\Shortcodes\LeadershipTeamShortcode;
use App\Shortcodes\MembersSectionShortcode;
use App\Shortcodes\InsightsShortcode;
use App\Shortcodes\RcicmembersPageShortcode;
use App\Shortcodes\RcicMemberShortcode;
use App\Shortcodes\RcicMembersDetailsShortcode;
use App\Shortcodes\ServicePurchaseShortcode;
use App\Shortcodes\ResourceSectionShortcode;
use App\Shortcodes\NewsShortcode;
use App\Shortcodes\ProcessingTimeShortcode;
use App\Shortcodes\FormBuilderShortcode;
use App\Shortcodes\FormShortcode;
use App\Shortcodes\SelectPersonShortcode;











class ShortcodesServiceProvider extends ServiceProvider
{
    public $blocks = [
        'hero_home'      => [
            'childs' => [
                'slides'
            ]
        ],

        'popup'          => [
            'childs' => [
                'client_avatars'
            ]
        ],

        'fifty_fifty' => [
            'childs' => [
                'items'
            ]
        ],
        'who_we_are' => [
            'childs' => [
                'items'
            ]
        ],
        'eligibility_section' => [
            'childs' => [
                'items'
            ]
        ],
        'step_by_step' => [
            'childs' => [
                'items'
            ]
        ],
        'why_us' => [
            'childs' => [
                'items'
            ]
        ],
        'why_canada' => [
            'childs' => [
                'items'
            ]
        ],
        'happy_clients' => [
            'childs' => [
                'items'
            ]
        ],
        'cta_section' => [
            'childs' => [
                'items'
            ]
        ],
        'who-we-are-banner' => [],
        'who-we-are_2' => [
            'childs' => [
                'items'
            ]
        ],
        'what-we-offer' => [
            'childs' => [
                'items'
            ]
        ],
        'mission_vision' => [
            'childs' => [
                'items'
            ]
        ],
        'what-makes-us' => [
            'childs' => [
                'items'
            ]
        ],
        'leadership_banner' => [],
        'immigration_banner' => [],
        'start-your_journey' => [
            'childs' => [
                'items'
            ]
        ],
        'settle-in_section' => [
            'childs' => [
                'items'
            ]
        ],
        'join-our_network' => [
            'childs' => [
                'items'
            ]
        ],
        'rcic_banner' => [],
        'rcic_connect' => [
            'childs' => [
                'items'
            ]
        ],
        'why-choose_rcic' => [
            'childs' => [
                'items'
            ]
        ],
        'partner-with_rcic' => [],
        'faq' => [
            'childs' => [
                'items'
            ]
        ],
        'faq_page' => [
            'childs' => [
                'items'
            ]
        ],
        'get_in_touch' => [
            'childs' => [
                'items'
            ]
        ],
        'contact_us_section' => [
            'childs' => [
                'items'
            ]
        ],

        'expert_immigration_section' => [],
        'generic_content' => [
            'childs' => [
                'items'
            ]
        ],
        'insight_details' => [],
        'education_form' => [],
        'work_permit_form' => [],
        'vistor_form' => [],
        'parmanent_residence_form' => [],
        'pr_extension_form' => [],
    'form' => [],
];

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        foreach ($this->blocks as $block => $atts) {
            $block = str_replace(' ', '_', $block);
            Shortcode::register($block, Block_Render::class);

            if (!empty($atts['childs']) && count($atts['childs']) > 0) {
                foreach ($atts['childs'] as $child) {
                    Shortcode::register("{$block}_{$child}", Block_Render::class);
                }
            }
        }

        $this->register_advanced();
    }

    public function register_advanced()
    {
        Shortcode::register('pathway_section', PathwaySectionShortcode::class);
        Shortcode::register('welcome_section', WelcomeSectionShortcode::class);
        Shortcode::register('leadership_team', LeadershipTeamShortcode::class);
        Shortcode::register('members_section', MembersSectionShortcode::class);
        Shortcode::register('insights', InsightsShortcode::class);
        Shortcode::register('rcic_member', RcicMemberShortcode::class);
        Shortcode::register('rcic_members_details', RcicMembersDetailsShortcode::class);
        Shortcode::register('service_purchase', ServicePurchaseShortcode::class);
        Shortcode::register('resource_section', ResourceSectionShortcode::class);
        Shortcode::register('news', NewsShortcode::class);
        Shortcode::register('processing_time', ProcessingTimeShortcode::class);
            Shortcode::register('form_builder', FormBuilderShortcode::class);
        Shortcode::register('form', FormShortcode::class);
        Shortcode::register('select_person', SelectPersonShortcode::class);
        Shortcode::register('form', FormShortcode::class);
}
}
