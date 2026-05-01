<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\File;
use App\Models\Page;
use App\Models\Ad;
use App\Models\MenuItem;

class GenerateFrenchTranslations extends Command
{
    protected $signature = 'tr:fr';
    protected $description = 'Translate content to French and generate lang file';

    public function handle()
    {
        $tr = new GoogleTranslate('fr');
        $translationArray = [];

        // Get content from pages (shortcodes)
        $content = $this->getShortcodeContent();

        // Extract translatable strings from shortcodes
        preg_match_all('/title="([^"]*)"/', $content, $titles);
        preg_match_all('/subtitle="([^"]*)"/', $content, $subtitles);
        preg_match_all('/label="([^"]*)"/', $content, $labels);
        preg_match_all('/name="([^"]*)"/', $content, $names);
        preg_match_all('/country="([^"]*)"/', $content, $countries);
        preg_match_all('/review="([^"]*)"/', $content, $reviews);
        preg_match_all('/message="([^"]*)"/', $content, $messages);
        preg_match_all('/details="([^"]*)"/', $content, $details);
        preg_match_all('/description="([^"]*)"/', $content, $descriptions);
        preg_match_all('/button_text="([^"]*)"/', $content, $buttonTexts);
        preg_match_all('/button_title="([^"]*)"/', $content, $buttonTitles);
        preg_match_all('/button1_title="([^"]*)"/', $content, $button1Titles);
        preg_match_all('/button2_title="([^"]*)"/', $content, $button2Titles);
        preg_match_all('/load_more_text="([^"]*)"/', $content, $loadMoreTexts);
        preg_match_all('/<li>(.*?)<\/li>/', $content, $listItems);

        // Collect shortcode fields
        $fields = [
            'title' => $titles[1],
            'subtitle' => $subtitles[1],
            'label' => $labels[1],
            'name' => $names[1],
            'country' => $countries[1],
            'review' => $reviews[1],
            'message' => $messages[1],
            'details' => $details[1],
            'description' => $descriptions[1],
            'button_text' => $buttonTexts[1],
            'button_title' => $buttonTitles[1],
            'button1_title' => $button1Titles[1],
            'button2_title' => $button2Titles[1],
            'load_more_text' => $loadMoreTexts[1],
            'list_item' => $listItems[1],
        ];

        // Translate shortcode fields
        foreach ($fields as $type => $items) {
            foreach ($items as $text) {
                if ($this->shouldTranslate($text)) {
                    $cleanText = $this->cleanHtml($text);
                    $protectedText = $this->protectTags($cleanText);
                    $translated = $tr->translate($protectedText);
                    $finalTranslation = $this->restoreTags($translated);
                    $translationArray[$cleanText] = $finalTranslation;
                    $this->info("Translated {$type}: {$cleanText}");
                }
            }
        }

        // Translate ads table fields
        $ads = Ad::all();
        foreach ($ads as $ad) {
            $adFields = [
                'ad_title' => $ad->title,
                'ad_description' => $ad->description,
                'ad_button_title' => $ad->button_title,
            ];

            foreach ($adFields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $cleanText = $this->cleanHtml($text);
                    $protectedText = $this->protectTags($cleanText);
                    $translated = $tr->translate($protectedText);
                    $finalTranslation = $this->restoreTags($translated);
                    $translationArray[$cleanText] = $finalTranslation;
                    $this->info("Translated {$type}: {$cleanText}");
                }
            }
        }

        // Translate menu_items table title
        $menuItems = MenuItem::all();
        foreach ($menuItems as $menuItem) {
            $text = $menuItem->title;
            if ($this->shouldTranslate($text)) {
                $cleanText = $this->cleanHtml($text);
                $protectedText = $this->protectTags($cleanText);
                $translated = $tr->translate($protectedText);
                $finalTranslation = $this->restoreTags($translated);
                $translationArray[$cleanText] = $finalTranslation;
                $this->info("Translated menu_item_title: {$cleanText}");
            }
        }

        // Translate services table fields
        $services = \App\Models\Service::all();
        foreach ($services as $service) {
            $serviceFields = [
                'service_title' => $service->title,
                'service_description' => $service->description,
                'service_button_title' => $service->button_title,
            ];

            foreach ($serviceFields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $cleanText = $this->cleanHtml($text);
                    $protectedText = $this->protectTags($cleanText);
                    $translated = $tr->translate($protectedText);
                    $finalTranslation = $this->restoreTags($translated);
                    $translationArray[$cleanText] = $finalTranslation;
                    $this->info("Translated {$type}: {$cleanText}");
                }
            }
        }

        // Translate service_types table fields
        $serviceTypes = \App\Models\ServiceType::all();
        foreach ($serviceTypes as $serviceType) {
            $serviceTypeFields = [
                'service_type_name' => $serviceType->name,
            ];

            foreach ($serviceTypeFields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $cleanText = $this->cleanHtml($text);
                    $protectedText = $this->protectTags($cleanText);
                    $translated = $tr->translate($protectedText);
                    $finalTranslation = $this->restoreTags($translated);
                    $translationArray[$cleanText] = $finalTranslation;
                    $this->info("Translated {$type}: {$cleanText}");
                }
            }
        }

        // Translate teams table fields
        $teams = \App\Models\Team::all();
        foreach ($teams as $team) {
            $teamFields = [
                'team_name' => $team->name,
                'team_position' => $team->position,
                'team_message' => $team->message,
                'team_experience' => $team->experience,
                'team_specialization' => $team->specialization,
                'team_about' => $team->about,
                'team_expertise' => $team->expertise,
            ];

            foreach ($teamFields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $cleanText = $this->cleanHtml($text);
                    $protectedText = $this->protectTags($cleanText);
                    $translated = $tr->translate($protectedText);
                    $finalTranslation = $this->restoreTags($translated);
                    $translationArray[$cleanText] = $finalTranslation;
                    $this->info("Translated {$type}: {$cleanText}");
                }
            }

            // Translate services JSON column
            if ($team->services) {
                $services = json_decode($team->services, true);
                foreach ($services as $index => $service) {
                    if (isset($service['title']) && $this->shouldTranslate($service['title'])) {
                        $cleanTitle = $this->cleanHtml($service['title']);
                        $protectedTitle = $this->protectTags($cleanTitle);
                        $translatedTitle = $tr->translate($protectedTitle);
                        $finalTitle = $this->restoreTags($translatedTitle);
                        $translationArray[$cleanTitle] = $finalTitle;
                        $this->info("Translated service title: {$cleanTitle}");
                    }

                    if (isset($service['details']) && $this->shouldTranslate($service['details'])) {
                        $cleanDetails = $this->cleanHtml($service['details']);
                        $protectedDetails = $this->protectTags($cleanDetails);
                        $translatedDetails = $tr->translate($protectedDetails);
                        $finalDetails = $this->restoreTags($translatedDetails);
                        $translationArray[$cleanDetails] = $finalDetails;
                        $this->info("Translated service details: {$cleanDetails}");
                    }
                }
            }
        }

        // Save to lang/fr/messages.php
        $langPath = resource_path('lang/fr/messages.php');
        $output = "<?php\n\nreturn [\n";
        foreach ($translationArray as $key => $value) {
            $escapedKey = addslashes($key);
            $escapedVal = addslashes($value);
            $output .= "    '{$escapedKey}' => '{$escapedVal}',\n";
        }
        $output .= "];\n";

        File::put($langPath, $output);
        $this->info("French translation file generated at: {$langPath}");
    }

    private function getShortcodeContent()
    {
        $pages = Page::all();
        $content = '';
        foreach ($pages as $page) {
            $content .= $page->content . "\n";
        }
        return $content;
    }

    private function shouldTranslate($text)
    {
        return !empty($text) && strlen($text) < 10000;
    }

    private function cleanHtml($text)
    {
        $text = strip_tags($text, '<span><br>');
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }

    private function protectTags(string $text): string
    {
        return str_ireplace(
            ['<span>', '</span>', '<br>'],
            ['[[SPAN]]', '[[/SPAN]]', '[[BR]]'],
            $text
        );
    }

    private function restoreTags(string $text): string
    {
        $text = preg_replace('/\[\[\s*SPAN\s*\]\]/i', '<span>', $text);
        $text = preg_replace('/\[\[\s*\/\s*SPAN\s*\]\]/i', '</span>', $text);
        $text = preg_replace('/\[\[\s*BR\s*\]\]/i', '<br>', $text);
        return $text;
    }
}
