<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Http;

class ChatbotRepository
{
    protected $apiUrl = 'https://notionhive-visaverse-chatbot.hf.space';
    protected $chatbotApiUrl = 'https://notionhive-visaverse-chatbot.hf.space'; // Replace with your actual API endpoint

    public function sendMessage($message)
    {
        try {
            $response = Http::post($this->apiUrl, [
                'inputs' => $message
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'error' => 'Failed to get response from chatbot',
                'status' => $response->status()
            ];

        } catch (\Exception $e) {
            return [
                'error' => 'Error connecting to chatbot service',
                'message' => $e->getMessage()
            ];
        }
    }

    public function all()
    {
        try {
            $response = Http::get("{$this->chatbotApiUrl}/get_faqs");
            return $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function find($id)
    {
        try {
            $response = Http::get("{$this->chatbotApiUrl}/{$id}");
            if ($response->successful()) {
                return $response->json();
            }
            throw new \Exception('Chatbot not found');
        } catch (\Exception $e) {
            throw new \Exception('Failed to find chatbot');
        }
    }

    public function create(array $data)
    {
        try {
            if (isset($data['file'])) {
                $response = Http::attach(
                    'file', 
                    file_get_contents($data['file']), 
                    basename($data['file'])
                )->post("{$this->chatbotApiUrl}/upload_faqs_csv");
            } else {
                $response = Http::post("{$this->chatbotApiUrl}/add_faq", $data);
            }
            if ($response->successful()) {
                return $response->json();
            }
            // dd($response);
            throw new \Exception('Failed to create chatbot');
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update($id, array $data)
    {
        try {
            $response = Http::put("{$this->chatbotApiUrl}/{$id}", $data);
            if ($response->successful()) {
                return $response->json();
            }
            throw new \Exception('Failed to update chatbot');
        } catch (\Exception $e) {
            throw new \Exception('Error updating chatbot');
        }
    }

    public function delete($id)
    {
        try {
            $response = Http::delete("{$this->chatbotApiUrl}/deleted/{$id}");
            return $response->successful();
        } catch (\Exception $e) {
            throw new \Exception('Error deleting chatbot');
        }
    }


    public function deleteAll()
    {
        // dd($this->chatbotApiUrl);
        try {
            $response = Http::delete("{$this->chatbotApiUrl}/delete/destroyall");
            return $response->successful();
        } catch (\Exception $e) {
            throw new \Exception('Error deleting all chatbot FAQs');
        }
    }

    public function retrain()
    {
        try {
            $response = Http::post("{$this->chatbotApiUrl}/retrain");
            return $response->successful();
        } catch (\Exception $e) {
            throw new \Exception('Error retraining chatbot');
        }
    }

}
