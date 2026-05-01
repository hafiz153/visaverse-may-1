<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use App\Models\Page;
use App\Models\Ad;
use App\Models\MenuItem;
use Exception;

class GenerateFrenchTranslation extends Command
{
    protected $signature = 'tr:fr1 {--chunk-size=4000} {--delay=1} {--use-cache=true} {--batch-size=10}';
    protected $description = 'Translate content to French and generate lang file with support for long texts';

    private $translator;
    private $translationArray = [];
    private $chunkSize;
    private $delay;
    private $useCache;
    private $batchSize;
    private $processed = 0;
    private $total = 0;

    public function handle()
    {
        $this->initializeSettings();
        $this->info("Starting translation process with chunk size: {$this->chunkSize}");
        
        try {
            // Process all content types
            $this->processPages();
            $this->processAds();
            $this->processMenuItems();
            $this->processServices();
            $this->processServiceTypes();
            $this->processTeams();
            
            // Save translations
            $this->saveTranslations();
            
            $this->info("Translation completed! Processed {$this->processed} items.");
        } catch (Exception $e) {
            $this->error("Translation failed: " . $e->getMessage());
            return 1;
        }

        return 0;
    }

    private function initializeSettings()
    {
        $this->translator = new GoogleTranslate('fr');
        $this->chunkSize = (int) $this->option('chunk-size');
        $this->delay = (int) $this->option('delay');
        $this->useCache = $this->option('use-cache') === 'true';
        $this->batchSize = (int) $this->option('batch-size');
    }

    private function processPages()
    {
        $this->info("Processing pages...");
        $content = $this->getShortcodeContent();
        
        if (empty($content)) {
            return;
        }

        // Extract all shortcode attributes
        $patterns = [
            'title' => '/title="([^"]*)"/s',
            'subtitle' => '/subtitle="([^"]*)"/s',
            'label' => '/label="([^"]*)"/s',
            'name' => '/name="([^"]*)"/s',
            'country' => '/country="([^"]*)"/s',
            'review' => '/review="([^"]*)"/s',
            'message' => '/message="([^"]*)"/s',
            'details' => '/details="([^"]*)"/s',
            'description' => '/description="([^"]*)"/s',
            'button_text' => '/button_text="([^"]*)"/s',
            'button_title' => '/button_title="([^"]*)"/s',
            'button1_title' => '/button1_title="([^"]*)"/s',
            'button2_title' => '/button2_title="([^"]*)"/s',
            'load_more_text' => '/load_more_text="([^"]*)"/s',
            'list_item' => '/<li>(.*?)<\/li>/s',
        ];

        foreach ($patterns as $type => $pattern) {
            preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);
            foreach ($matches as $match) {
                $text = $match[1] ?? '';
                if ($this->shouldTranslate($text)) {
                    $this->translateAndStore($text, "shortcode_{$type}");
                }
            }
        }
    }

    private function processAds()
    {
        $this->info("Processing ads...");
        $ads = Ad::all();
        $this->total += $ads->count() * 3; // 3 fields per ad

        foreach ($ads as $ad) {
            $fields = [
                'ad_title' => $ad->title,
                'ad_description' => $ad->description,
                'ad_button_title' => $ad->button_title,
            ];

            foreach ($fields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $this->translateAndStore($text, $type);
                }
            }
        }
    }

    private function processMenuItems()
    {
        $this->info("Processing menu items...");
        $menuItems = MenuItem::all();
        $this->total += $menuItems->count();

        foreach ($menuItems as $menuItem) {
            if ($this->shouldTranslate($menuItem->title)) {
                $this->translateAndStore($menuItem->title, 'menu_item_title');
            }
        }
    }

    private function processServices()
    {
        $this->info("Processing services...");
        $services = \App\Models\Service::all();
        $this->total += $services->count() * 3;

        foreach ($services as $service) {
            $fields = [
                'service_title' => $service->title,
                'service_description' => $service->description,
                'service_button_title' => $service->button_title,
            ];

            foreach ($fields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $this->translateAndStore($text, $type);
                }
            }
        }
    }

    private function processServiceTypes()
    {
        $this->info("Processing service types...");
        $serviceTypes = \App\Models\ServiceType::all();
        $this->total += $serviceTypes->count();

        foreach ($serviceTypes as $serviceType) {
            if ($this->shouldTranslate($serviceType->name)) {
                $this->translateAndStore($serviceType->name, 'service_type_name');
            }
        }
    }

    private function processTeams()
    {
        $this->info("Processing teams...");
        $teams = \App\Models\Team::all();
        
        foreach ($teams as $team) {
            // Process basic team fields
            $fields = [
                'team_name' => $team->name,
                'team_position' => $team->position,
                'team_message' => $team->message,
                'team_experience' => $team->experience,
                'team_specialization' => $team->specialization,
                'team_about' => $team->about,
                'team_expertise' => $team->expertise,
            ];

            foreach ($fields as $type => $text) {
                if ($this->shouldTranslate($text)) {
                    $this->translateAndStore($text, $type);
                }
            }

            // Process JSON services
            $this->processTeamServices($team);
        }
    }

    private function processTeamServices($team)
    {
        if (!$team->services) {
            return;
        }

        try {
            $services = json_decode($team->services, true);
            if (!is_array($services)) {
                return;
            }

            foreach ($services as $service) {
                if (isset($service['title']) && $this->shouldTranslate($service['title'])) {
                    $this->translateAndStore($service['title'], 'team_service_title');
                }

                if (isset($service['details']) && $this->shouldTranslate($service['details'])) {
                    $this->translateAndStore($service['details'], 'team_service_details');
                }
            }
        } catch (Exception $e) {
            $this->warn("Failed to process team services for team ID {$team->id}: " . $e->getMessage());
        }
    }

    private function translateAndStore($text, $context = '')
    {
        if (!$this->shouldTranslate($text)) {
            return;
        }

        $cleanText = $this->cleanText($text);
        $cacheKey = 'translation_' . md5($cleanText);

        // Check cache first
        if ($this->useCache && Cache::has($cacheKey)) {
            $translation = Cache::get($cacheKey);
            $this->translationArray[$cleanText] = $translation;
            $this->processed++;
            $this->line("Cached translation for {$context}: " . $this->truncateForDisplay($cleanText));
            return;
        }

        // Handle long texts by chunking
        if (strlen($cleanText) > $this->chunkSize) {
            $translation = $this->translateLongText($cleanText, $context);
        } else {
            $translation = $this->translateText($cleanText, $context);
        }

        if ($translation) {
            $this->translationArray[$cleanText] = $translation;
            
            // Cache the translation
            if ($this->useCache) {
                Cache::put($cacheKey, $translation, now()->addDays(30));
            }
            
            $this->processed++;
            $this->info("Translated {$context}: " . $this->truncateForDisplay($cleanText));
        }
    }

    private function translateLongText($text, $context = '')
    {
        $this->line("Processing long text ({$context}): " . strlen($text) . " characters");
        
        // Smart chunking - try to split at sentence boundaries
        $chunks = $this->smartChunk($text, $this->chunkSize);
        $translatedChunks = [];

        foreach ($chunks as $index => $chunk) {
            $this->line("Translating chunk " . ($index + 1) . "/" . count($chunks));
            
            $translatedChunk = $this->translateText($chunk, "{$context}_chunk_" . ($index + 1));
            if ($translatedChunk) {
                $translatedChunks[] = $translatedChunk;
            } else {
                $this->warn("Failed to translate chunk " . ($index + 1));
                $translatedChunks[] = $chunk; // Keep original if translation fails
            }
            
            // Add delay between chunks to respect API limits
            if ($index < count($chunks) - 1) {
                sleep($this->delay);
            }
        }

        return implode(' ', $translatedChunks);
    }

    private function translateText($text, $context = '')
    {
        $retries = 3;
        $protectedText = $this->protectTags($text);

        while ($retries > 0) {
            try {
                $translated = $this->translator->translate($protectedText);
                sleep($this->delay);
                return $this->restoreTags($translated);
            } catch (Exception $e) {
                $retries--;
                $this->warn("Translation attempt failed for {$context}. Retries left: {$retries}. Error: " . $e->getMessage());
                
                if ($retries > 0) {
                    sleep($this->delay * 2); // Longer delay before retry
                }
            }
        }

        $this->error("Failed to translate after multiple attempts: {$context}");
        return null;
    }

    private function smartChunk($text, $maxLength)
    {
        if (strlen($text) <= $maxLength) {
            return [$text];
        }

        $chunks = [];
        $sentences = preg_split('/(?<=[.!?])\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        $currentChunk = '';
        
        foreach ($sentences as $sentence) {
            // If adding this sentence would exceed the limit
            if (strlen($currentChunk . ' ' . $sentence) > $maxLength) {
                // If current chunk is not empty, save it
                if (!empty($currentChunk)) {
                    $chunks[] = trim($currentChunk);
                    $currentChunk = '';
                }
                
                // If single sentence is too long, split it by words
                if (strlen($sentence) > $maxLength) {
                    $wordChunks = $this->chunkByWords($sentence, $maxLength);
                    $chunks = array_merge($chunks, $wordChunks);
                } else {
                    $currentChunk = $sentence;
                }
            } else {
                $currentChunk .= (empty($currentChunk) ? '' : ' ') . $sentence;
            }
        }
        
        // Don't forget the last chunk
        if (!empty($currentChunk)) {
            $chunks[] = trim($currentChunk);
        }
        
        return $chunks;
    }

    private function chunkByWords($text, $maxLength)
    {
        $words = explode(' ', $text);
        $chunks = [];
        $currentChunk = '';
        
        foreach ($words as $word) {
            if (strlen($currentChunk . ' ' . $word) > $maxLength) {
                if (!empty($currentChunk)) {
                    $chunks[] = trim($currentChunk);
                    $currentChunk = '';
                }
                
                // If single word is still too long, force split
                if (strlen($word) > $maxLength) {
                    $chunks[] = substr($word, 0, $maxLength);
                } else {
                    $currentChunk = $word;
                }
            } else {
                $currentChunk .= (empty($currentChunk) ? '' : ' ') . $word;
            }
        }
        
        if (!empty($currentChunk)) {
            $chunks[] = trim($currentChunk);
        }
        
        return $chunks;
    }

    private function getShortcodeContent()
    {
        return Page::all()->pluck('content')->implode("\n");
    }

    private function shouldTranslate($text)
    {
        if (empty($text) || is_null($text)) {
            return false;
        }
        
        $text = trim($text);
        
        // Skip very short texts, URLs, email addresses, etc.
        if (strlen($text) < 2) {
            return false;
        }
        
        // Skip if it's just numbers or special characters
        if (preg_match('/^[\d\s\-\+\(\)\.]+$/', $text)) {
            return false;
        }
        
        // Skip URLs
        if (filter_var($text, FILTER_VALIDATE_URL)) {
            return false;
        }
        
        // Skip email addresses
        if (filter_var($text, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Skip if already translated (exists in array)
        if (isset($this->translationArray[trim($text)])) {
            return false;
        }
        
        return true;
    }

    private function cleanText($text)
    {
        // More comprehensive HTML cleaning while preserving important tags
        $text = strip_tags($text, '<span><br><p><strong><em><b><i>');
        
        // Normalize whitespace but preserve intentional line breaks
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n\s*\n/', "\n\n", $text);
        
        return trim($text);
    }

    private function protectTags(string $text): string
    {
        $protections = [
            '<span>' => '[[SPAN_OPEN]]',
            '</span>' => '[[SPAN_CLOSE]]',
            '<br>' => '[[BR]]',
            '<br/>' => '[[BR_SLASH]]',
            '<p>' => '[[P_OPEN]]',
            '</p>' => '[[P_CLOSE]]',
            '<strong>' => '[[STRONG_OPEN]]',
            '</strong>' => '[[STRONG_CLOSE]]',
            '<em>' => '[[EM_OPEN]]',
            '</em>' => '[[EM_CLOSE]]',
            '<b>' => '[[B_OPEN]]',
            '</b>' => '[[B_CLOSE]]',
            '<i>' => '[[I_OPEN]]',
            '</i>' => '[[I_CLOSE]]',
        ];
        
        return str_ireplace(array_keys($protections), array_values($protections), $text);
    }

    private function restoreTags(string $text): string
    {
        $restorations = [
            '/\[\[\s*SPAN_OPEN\s*\]\]/i' => '<span>',
            '/\[\[\s*SPAN_CLOSE\s*\]\]/i' => '</span>',
            '/\[\[\s*BR\s*\]\]/i' => '<br>',
            '/\[\[\s*BR_SLASH\s*\]\]/i' => '<br/>',
            '/\[\[\s*P_OPEN\s*\]\]/i' => '<p>',
            '/\[\[\s*P_CLOSE\s*\]\]/i' => '</p>',
            '/\[\[\s*STRONG_OPEN\s*\]\]/i' => '<strong>',
            '/\[\[\s*STRONG_CLOSE\s*\]\]/i' => '</strong>',
            '/\[\[\s*EM_OPEN\s*\]\]/i' => '<em>',
            '/\[\[\s*EM_CLOSE\s*\]\]/i' => '</em>',
            '/\[\[\s*B_OPEN\s*\]\]/i' => '<b>',
            '/\[\[\s*B_CLOSE\s*\]\]/i' => '</b>',
            '/\[\[\s*I_OPEN\s*\]\]/i' => '<i>',
            '/\[\[\s*I_CLOSE\s*\]\]/i' => '</i>',
        ];
        
        return preg_replace(array_keys($restorations), array_values($restorations), $text);
    }

    private function saveTranslations()
    {
        $langPath = resource_path('lang/fr/messages.php');
        
        // Ensure directory exists
        $langDir = dirname($langPath);
        if (!File::isDirectory($langDir)) {
            File::makeDirectory($langDir, 0755, true);
        }

        // Sort translations for better organization
        ksort($this->translationArray);

        $output = "<?php\n\n";
        $output .= "// Auto-generated French translation file\n";
        $output .= "// Generated on: " . now()->format('Y-m-d H:i:s') . "\n";
        $output .= "// Total translations: " . count($this->translationArray) . "\n\n";
        $output .= "return [\n";
        
        foreach ($this->translationArray as $key => $value) {
            $escapedKey = addslashes($key);
            $escapedVal = addslashes($value);
            $output .= "    '{$escapedKey}' => '{$escapedVal}',\n";
        }
        
        $output .= "];\n";

        File::put($langPath, $output);
        $this->info("French translation file generated at: {$langPath}");
        $this->info("Total translations saved: " . count($this->translationArray));
    }

    private function truncateForDisplay($text, $length = 100)
    {
        return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
    }
}