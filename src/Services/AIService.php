<?php

namespace App\Services;

class AIService
{
    private $vertexApiKey;
    private $elevenLabsApiKey;
    private $grokApiKey;
    private $geminiApiKey;

    public function __construct()
    {
        $this->vertexApiKey = $_ENV['VERTEX_API_KEY'] ?? '';
        $this->elevenLabsApiKey = $_ENV['ELEVENLABS_API_KEY'] ?? '';
        $this->grokApiKey = $_ENV['GROK_API_KEY'] ?? '';
        $this->geminiApiKey = $_ENV['GEMINI_API_KEY'] ?? '';
    }

    public function analyzeSymptoms($symptoms)
    {
        // In a real application, this would call Vertex AI or Gemini API
        // $client = new \Google\Cloud\AIPlatform\V1\PredictionServiceClient();
        // ...
        
        // Mock intelligent response
        $keywords = [
            'headache' => ['Migraine', 'Tension Headache', 'Sinusitis'],
            'fever' => ['Flu', 'Viral Infection', 'COVID-19'],
            'cough' => ['Bronchitis', 'Common Cold', 'Pneumonia'],
            'stomach' => ['Gastritis', 'Food Poisoning', 'IBS']
        ];

        $diagnosis = [];
        foreach ($keywords as $key => $diseases) {
            if (stripos($symptoms, $key) !== false) {
                $diagnosis = array_merge($diagnosis, $diseases);
            }
        }

        if (empty($diagnosis)) {
            $diagnosis = ['General Consultation Required'];
        }

        return [
            'diagnosis' => implode(', ', array_unique($diagnosis)),
            'confidence' => 0.85 + (mt_rand(-5, 5) / 100), // Random confidence between 0.80 and 0.90
            'recommendations' => [
                'Rest and hydration',
                'Monitor temperature',
                'Consult a specialist if symptoms persist for > 2 days'
            ],
            'risk_level' => count($diagnosis) > 2 ? 'Moderate' : 'Low'
        ];
    }

    public function voiceToText($audioFile)
    {
        // Placeholder for Whisper API
        // $client = new \GuzzleHttp\Client();
        // $response = $client->post('https://api.openai.com/v1/audio/transcriptions', ...);
        
        return "Patient reported severe headache and nausea starting yesterday evening.";
    }

    public function generateVoiceResponse($text)
    {
        // Placeholder for ElevenLabs API
        // Returns a URL to an audio file
        return "/assets/audio/sample_response.mp3"; // Ensure this file exists or handle 404
    }

    public function chatWithDoctor($message)
    {
        // Placeholder for Gemini / Grok
        $responses = [
            "I understand. Can you tell me how long you've been feeling this way?",
            "Have you taken any medication for this recently?",
            "Based on what you're saying, it sounds like you might need some rest. However, if it gets worse, please see a doctor.",
            "I'm an AI assistant, but I can help guide you. Please describe your pain level on a scale of 1 to 10."
        ];
        
        return $responses[array_rand($responses)];
    }

    public function therapistResponse($message)
    {
        // AI Therapist for emotional/psychological support
        $responses = [
            "I hear you. It's completely normal to feel this way. Can you tell me more about what's been troubling you?",
            "Thank you for sharing that with me. How long have you been experiencing these feelings?",
            "It sounds like you're going through a difficult time. Remember, it's okay to ask for help. What coping strategies have you tried?",
            "Your feelings are valid. Let's work through this together. On a scale of 1-10, how would you rate your stress level right now?",
            "I'm here to support you. Have you considered speaking with a professional therapist about this?"
        ];
        
        return $responses[array_rand($responses)];
    }

    public function dentistResponse($message)
    {
        // AI Dentist for dental consultations
        $keywords = [
            'pain' => 'Tooth pain can indicate several issues. Is the pain sharp or dull? Does it worsen with hot/cold foods?',
            'cavity' => 'Cavities require professional treatment. I recommend scheduling a dental appointment soon.',
            'bleeding' => 'Bleeding gums may indicate gingivitis. Improve your oral hygiene and consider a dental check-up.',
            'whitening' => 'For teeth whitening, professional treatments are most effective. Avoid excessive coffee and tobacco.'
        ];

        foreach ($keywords as $key => $response) {
            if (stripos($message, $key) !== false) {
                return $response;
            }
        }

        return "For dental concerns, I recommend booking an appointment with a dentist. Can you describe your symptoms in more detail?";
    }

    public function marketAssistant($message, $products = [])
    {
        // AI Shopping Assistant for pharmacy
        $message = strtolower($message);
        
        // Product recommendations based on keywords
        $keywords = [
            'pain' => ['Paracetamol', 'Ibuprofen', 'Aspirin'],
            'cold' => ['Cold Relief', 'Vitamin C', 'Cough Syrup'],
            'headache' => ['Paracetamol', 'Ibuprofen', 'Migraine Relief'],
            'fever' => ['Paracetamol', 'Ibuprofen', 'Fever Reducer'],
            'allergy' => ['Antihistamine', 'Allergy Relief', 'Cetirizine'],
            'stomach' => ['Antacid', 'Digestive Aid', 'Probiotics'],
            'vitamin' => ['Multivitamin', 'Vitamin D', 'Vitamin C']
        ];

        $recommendations = [];
        foreach ($keywords as $key => $items) {
            if (stripos($message, $key) !== false) {
                $recommendations = array_merge($recommendations, $items);
            }
        }

        if (empty($recommendations)) {
            return [
                'message' => "I can help you find the right products. What symptoms are you experiencing?",
                'products' => []
            ];
        }

        // Filter actual products from database
        $matchedProducts = [];
        foreach ($products as $product) {
            foreach ($recommendations as $rec) {
                if (stripos($product['name'], $rec) !== false) {
                    $matchedProducts[] = $product;
                    break;
                }
            }
        }

        return [
            'message' => "Based on your symptoms, I recommend the following products:",
            'products' => array_slice($matchedProducts, 0, 5),
            'advice' => "If symptoms persist for more than 3 days, please consult a doctor."
        ];
    }

    public function generateBlogPost($topic, $keywords = [])
    {
        // AI-generated health blog content
        $templates = [
            'Understanding {topic}: A Comprehensive Guide',
            'Top 10 Tips for {topic}',
            '{topic}: What You Need to Know',
            'The Science Behind {topic}',
            'Managing {topic}: Expert Advice'
        ];

        $title = str_replace('{topic}', $topic, $templates[array_rand($templates)]);

        // Generate content (mock - in production, use Gemini/GPT API)
        $content = $this->generateHealthContent($topic, $keywords);

        return [
            'title' => $title,
            'content' => $content,
            'slug' => strtolower(str_replace(' ', '-', $title)),
            'keywords' => implode(', ', $keywords)
        ];
    }

    private function generateHealthContent($topic, $keywords)
    {
        // Mock AI-generated content
        $intro = "In today's health landscape, understanding $topic is crucial for maintaining optimal wellness. ";
        $intro .= "This comprehensive guide will help you navigate the complexities of $topic and make informed decisions about your health.";

        $sections = [
            "<h2>What is $topic?</h2><p>$topic is an important aspect of health that affects millions of people worldwide. Understanding its fundamentals can help you take proactive steps toward better health.</p>",
            
            "<h2>Key Benefits</h2><ul><li>Improved overall health and wellbeing</li><li>Better disease prevention</li><li>Enhanced quality of life</li><li>Reduced healthcare costs</li></ul>",
            
            "<h2>Common Symptoms to Watch For</h2><p>Early detection is key. Be aware of warning signs and consult a healthcare professional if you experience persistent symptoms.</p>",
            
            "<h2>Prevention and Management</h2><p>Lifestyle modifications, regular check-ups, and following medical advice are essential for managing $topic effectively.</p>",
            
            "<h2>When to See a Doctor</h2><p>If you experience severe symptoms or have concerns about $topic, don't hesitate to consult with a healthcare professional.</p>"
        ];

        $conclusion = "<h2>Conclusion</h2><p>Managing $topic requires a comprehensive approach combining medical care, lifestyle changes, and regular monitoring. Stay informed and take charge of your health today.</p>";

        return $intro . implode("\n\n", $sections) . "\n\n" . $conclusion;
    }

    public function generateBlogImage($topic)
    {
        // Mock image generation - in production, use DALL-E, Midjourney, or Stable Diffusion API
        $imagePrompt = "Professional medical illustration about $topic, clean, modern, healthcare theme";
        
        // Return mock image URL
        return [
            'url' => '/assets/img/blog/ai-generated-' . time() . '.jpg',
            'alt' => "Illustration about $topic",
            'prompt' => $imagePrompt
        ];
    }

    public function pregnancyAssistant($message, $week = null)
    {
        // AI Assistant for Pregnancy
        $message = strtolower($message);
        
        // Week-by-week advice
        if ($week) {
            $weekData = [
                '1-4' => "You are in the early stages! Focus on taking prenatal vitamins, especially folic acid. Avoid alcohol and smoking.",
                '5-8' => "Your baby's heart is beating! You might experience morning sickness. Eat small, frequent meals.",
                '9-12' => "The critical development period is ending. You might have your first ultrasound soon.",
                '13-16' => "Welcome to the second trimester! Energy levels usually improve. It's a good time for gentle exercise.",
                '17-20' => "You might feel the baby move (quickening). The anatomy scan usually happens around week 20.",
                '21-24' => "The baby can hear sounds now. Talk or sing to your bump!",
                '25-28' => "Third trimester is approaching. Glucose screening usually happens now.",
                '29-32' => "Baby is gaining weight rapidly. You might feel more back pain or heartburn.",
                '33-36' => "Pack your hospital bag! The baby is practicing breathing movements.",
                '37-40' => "Full term! Watch for signs of labor like contractions or water breaking."
            ];

            foreach ($weekData as $range => $advice) {
                [$start, $end] = explode('-', $range);
                if ($week >= $start && $week <= $end) {
                    return "Week $week: $advice";
                }
            }
            return "Congratulations on your pregnancy! Please consult your doctor for specific advice for week $week.";
        }

        // General Q&A
        $keywords = [
            'diet' => "Eat a balanced diet with plenty of fruits, vegetables, and protein. Avoid raw fish, unpasteurized dairy, and high-mercury fish.",
            'pain' => "Mild cramping is normal, but severe pain should be checked. Round ligament pain is common in the second trimester.",
            'nausea' => "Morning sickness is common. Ginger, crackers, and staying hydrated can help. If severe, consult your doctor.",
            'exercise' => "Walking, swimming, and prenatal yoga are generally safe. Avoid high-impact sports or activities with fall risk.",
            'sleep' => "Sleep on your side (preferably left) as your belly grows. Use pillows for support.",
            'labor' => "Signs of labor include regular contractions, water breaking, and losing the mucus plug."
        ];

        foreach ($keywords as $key => $response) {
            if (stripos($message, $key) !== false) {
                return $response;
            }
        }

        return "I'm your pregnancy assistant. I can help with week-by-week advice, diet tips, and common symptoms. How can I help you today?";
    }
}
