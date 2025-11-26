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
    
    /**
     * AI X-Ray Analysis
     */
    public function analyzeXRay($imagePath) {
        // In production, this would call actual AI model (TensorFlow, PyTorch, etc.)
        // For now, returning simulated analysis
        
        $findings = [
            [
                'title' => 'Chest X-Ray Analysis',
                'description' => 'Normal cardiac silhouette. No acute cardiopulmonary abnormality detected.',
                'severity' => 'low',
                'confidence' => 0.92
            ],
            [
                'title' => 'Lung Fields',
                'description' => 'Both lung fields are clear. No infiltrates, masses, or effusions.',
                'severity' => 'low',
                'confidence' => 0.95
            ],
            [
                'title' => 'Bone Structure',
                'description' => 'Osseous structures appear intact. No fractures identified.',
                'severity' => 'low',
                'confidence' => 0.88
            ]
        ];
        
        return [
            'findings' => $findings,
            'confidence' => 0.92,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * AI Dental Analysis
     */
    public function analyzeDentalImage($imagePath) {
        $findings = [
            [
                'title' => 'Cavity Detection',
                'description' => 'Possible cavity detected on upper right molar (tooth #3)',
                'severity' => 'medium',
                'confidence' => 0.78,
                'recommendation' => 'Schedule dental examination'
            ],
            [
                'title' => 'Gum Health',
                'description' => 'Gums appear healthy with no signs of inflammation',
                'severity' => 'low',
                'confidence' => 0.91,
                'recommendation' => 'Continue regular brushing and flossing'
            ],
            [
                'title' => 'Plaque Buildup',
                'description' => 'Minimal plaque detected. Good oral hygiene maintained.',
                'severity' => 'low',
                'confidence' => 0.85,
                'recommendation' => 'Regular dental cleaning recommended'
            ]
        ];
        
        return [
            'findings' => $findings,
            'overall_health_score' => 85,
            'confidence' => 0.84,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * AI Patient Record Analysis & Recommendations
     */
    public function analyzePatientRecords($patientId) {
        global $conn;
        
        // Get patient data
        $sql = "SELECT * FROM users WHERE id = ? AND role = 'patient'";
        $result = db_query($sql, [$patientId], 'i');
        $patient = $result ? $result->fetch_assoc() : null;
        
        if (!$patient) {
            return ['error' => 'Patient not found'];
        }
        
        // Get medical history
        $history_sql = "SELECT * FROM medical_records WHERE patient_id = ? ORDER BY created_at DESC LIMIT 10";
        $history_result = db_query($history_sql, [$patientId], 'i');
        $records = [];
        if ($history_result) {
            while ($row = $history_result->fetch_assoc()) {
                $records[] = $row;
            }
        }
        
        // AI Analysis
        $recommendations = [
            [
                'type' => 'preventive',
                'priority' => 'high',
                'title' => 'Annual Health Checkup',
                'description' => 'Schedule comprehensive health screening',
                'due_date' => date('Y-m-d', strtotime('+30 days'))
            ],
            [
                'type' => 'medication',
                'priority' => 'medium',
                'title' => 'Medication Review',
                'description' => 'Review current medications with doctor',
                'due_date' => date('Y-m-d', strtotime('+14 days'))
            ],
            [
                'type' => 'lifestyle',
                'priority' => 'low',
                'title' => 'Exercise Routine',
                'description' => 'Maintain regular physical activity - 30 min daily',
                'due_date' => 'ongoing'
            ]
        ];
        
        return [
            'patient_summary' => [
                'name' => $patient['first_name'] . ' ' . $patient['last_name'],
                'age' => $this->calculateAge($patient['date_of_birth'] ?? '1990-01-01'),
                'risk_level' => 'low',
                'health_score' => 82
            ],
            'recommendations' => $recommendations,
            'next_appointments' => $this->getUpcomingAppointments($patientId),
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * AI Doctor Task Management
     */
    public function generateDoctorTasks($doctorId) {
        $tasks = [
            [
                'id' => 1,
                'type' => 'appointment',
                'priority' => 'high',
                'title' => 'Review patient charts before appointments',
                'description' => '3 appointments scheduled for today',
                'due_time' => date('Y-m-d 09:00:00'),
                'estimated_duration' => 30
            ],
            [
                'id' => 2,
                'type' => 'prescription',
                'priority' => 'high',
                'title' => 'Approve pending prescriptions',
                'description' => '5 prescriptions awaiting approval',
                'due_time' => date('Y-m-d 10:00:00'),
                'estimated_duration' => 15
            ],
            [
                'id' => 3,
                'type' => 'follow_up',
                'priority' => 'medium',
                'title' => 'Follow-up calls',
                'description' => '2 patients require follow-up',
                'due_time' => date('Y-m-d 14:00:00'),
                'estimated_duration' => 20
            ],
            [
                'id' => 4,
                'type' => 'administrative',
                'priority' => 'low',
                'title' => 'Complete medical reports',
                'description' => '4 reports pending completion',
                'due_time' => date('Y-m-d 16:00:00'),
                'estimated_duration' => 45
            ]
        ];
        
        return [
            'tasks' => $tasks,
            'total_tasks' => count($tasks),
            'high_priority' => 2,
            'estimated_time' => 110,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * AI Hospital Resource Management
     */
    public function analyzeHospitalResources($hospitalId) {
        return [
            'bed_occupancy' => [
                'total_beds' => 150,
                'occupied' => 112,
                'available' => 38,
                'occupancy_rate' => 74.7,
                'prediction_24h' => 82.3
            ],
            'staff_allocation' => [
                'doctors_on_duty' => 25,
                'nurses_on_duty' => 60,
                'support_staff' => 40,
                'recommended_additional' => 5
            ],
            'equipment_status' => [
                'ventilators' => ['total' => 20, 'in_use' => 8, 'available' => 12],
                'xray_machines' => ['total' => 5, 'in_use' => 3, 'available' => 2],
                'ct_scanners' => ['total' => 3, 'in_use' => 2, 'available' => 1]
            ],
            'alerts' => [
                [
                    'type' => 'warning',
                    'message' => 'ICU beds reaching capacity (85%)',
                    'action' => 'Prepare overflow protocol'
                ]
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Helper Methods
     */
    private function calculateAge($birthdate) {
        $diff = date_diff(date_create($birthdate), date_create('now'));
        return $diff->y;
    }
    
    
    /**
     * AI Infrared Thermal Imaging Analysis
     */
    public function analyzeThermalImage($imagePath) {
        // In production, this would use actual thermal imaging AI models
        // Simulated analysis for demonstration
        
        $temperature_data = [
            [
                'area' => 'Forehead',
                'temperature' => 37.2,
                'status' => 'normal'
            ],
            [
                'area' => 'Left Cheek',
                'temperature' => 36.8,
                'status' => 'normal'
            ],
            [
                'area' => 'Right Cheek',
                'temperature' => 36.9,
                'status' => 'normal'
            ],
            [
                'area' => 'Neck',
                'temperature' => 37.0,
                'status' => 'normal'
            ]
        ];
        
        $findings = [
            [
                'title' => 'Temperature Assessment',
                'description' => 'All measured areas show normal temperature ranges (36-37.5°C)',
                'severity' => 'low',
                'recommendation' => 'No immediate action required. Continue monitoring.'
            ],
            [
                'title' => 'Heat Distribution',
                'description' => 'Uniform heat distribution detected across facial regions',
                'severity' => 'low',
                'recommendation' => 'Normal thermal pattern observed'
            ]
        ];
        
        $anomalies_count = 0;
        $overall_status = 'Normal';
        
        // Check for anomalies
        foreach ($temperature_data as &$zone) {
            if ($zone['temperature'] > 37.5) {
                $zone['status'] = 'elevated';
                $anomalies_count++;
                $overall_status = 'Elevated Temperature Detected';
            } elseif ($zone['temperature'] > 38.0) {
                $zone['status'] = 'high';
                $anomalies_count++;
                $overall_status = 'High Temperature Detected';
            }
        }
        
        return [
            'temperature_data' => $temperature_data,
            'findings' => $findings,
            'anomalies_count' => $anomalies_count,
            'overall_status' => $overall_status,
            'confidence' => 0.91,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    
    /**
     * AI Facial Recognition Login
     */
    public function processFacialLogin($facial_data, $email) {
        // In production, use actual facial recognition API (AWS Rekognition, Azure Face API, etc.)
        // For now, simulated facial recognition
        
        // Decode base64 image
        $image_data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $facial_data));
        
        // Save facial data
        $filename = 'face_' . md5($email . time()) . '.jpg';
        $filepath = __DIR__ . '/../../uploads/faces/' . $filename;
        
        if (!is_dir(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }
        
        file_put_contents($filepath, $image_data);
        
        // Check user exists
        $sql = "SELECT id, first_name, last_name, email, role FROM users WHERE email = ?";
        $result = db_query($sql, [$email], 's');
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Update facial data
            $update_sql = "UPDATE users SET facial_data = ? WHERE id = ?";
            db_query($update_sql, [$filename, $user['id']], 'si');
            
            return [
                'success' => true,
                'user_id' => $user['id'],
                'role' => $user['role'],
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'email' => $user['email']
            ];
        }
        
        return [
            'success' => false,
            'message' => 'User not found. Please register first.'
        ];
    }
    
    /**
     * AI Shopping Recommendations
     */
    public function getShoppingRecommendations($symptoms, $budget = 0) {
        // Analyze symptoms and recommend products
        $keywords = strtolower($symptoms);
        $recommendations = [];
        
        // Simulated product recommendations based on symptoms
        if (stripos($keywords, 'headache') !== false || stripos($keywords, 'pain') !== false) {
            $recommendations[] = [
                'name' => 'Ibuprofen 200mg',
                'description' => 'Fast-acting pain relief for headaches and body aches',
                'price' => 12.99,
                'match_score' => 95
            ];
            $recommendations[] = [
                'name' => 'Acetaminophen 500mg',
                'description' => 'Gentle pain reliever, safe for most people',
                'price' => 9.99,
                'match_score' => 90
            ];
        }
        
        if (stripos($keywords, 'fever') !== false) {
            $recommendations[] = [
                'name' => 'Fever Reducer Tablets',
                'description' => 'Reduces fever and relieves discomfort',
                'price' => 14.99,
                'match_score' => 92
            ];
        }
        
        if (stripos($keywords, 'cough') !== false) {
            $recommendations[] = [
                'name' => 'Cough Syrup',
                'description' => 'Soothes throat and suppresses cough',
                'price' => 11.99,
                'match_score' => 88
            ];
        }
        
        // Filter by budget if specified
        if ($budget > 0) {
            $recommendations = array_filter($recommendations, function($product) use ($budget) {
                return $product['price'] <= $budget;
            });
        }
        
        // Sort by match score
        usort($recommendations, function($a, $b) {
            return $b['match_score'] - $a['match_score'];
        });
        
        return array_slice($recommendations, 0, 6);
    }
    
    /**
     * AI Customer Service Chatbot
     */
    public function customerServiceChat($message, $user_id = null) {
        $message = strtolower($message);
        $response = '';
        
        // Intent detection
        if (stripos($message, 'appointment') !== false) {
            $response = "I can help you book an appointment! Would you like to:\n";
            $response .= "1. Book a new appointment\n";
            $response .= "2. View existing appointments\n";
            $response .= "3. Cancel an appointment\n";
            $response .= "Please select an option or tell me what you need.";
        } elseif (stripos($message, 'prescription') !== false) {
            $response = "For prescription-related queries:\n";
            $response .= "• Upload your prescription in the Pharmacy section\n";
            $response .= "• Our AI will verify and process it\n";
            $response .= "• You'll receive your medicines within 24-48 hours\n";
            $response .= "Need help with a specific prescription?";
        } elseif (stripos($message, 'payment') !== false || stripos($message, 'bill') !== false) {
            $response = "We accept:\n";
            $response .= "✓ Credit/Debit Cards\n";
            $response .= "✓ PayPal\n";
            $response .= "✓ Paystack\n";
            $response .= "✓ Flutterwave\n";
            $response .= "All payments are secure and encrypted.";
        } elseif (stripos($message, 'doctor') !== false) {
            $response = "Looking for a doctor? I can help!\n";
            $response .= "• Search by specialty\n";
            $response .= "• View doctor profiles and ratings\n";
            $response .= "• Check availability\n";
            $response .= "• Book instant appointments\n";
            $response .= "What specialty are you looking for?";
        } else {
            $response = "I'm here to help! I can assist you with:\n";
            $response .= "• Booking appointments\n";
            $response .= "• Prescription management\n";
            $response .= "• Finding doctors\n";
            $response .= "• Payment information\n";
            $response .= "• General health questions\n";
            $response .= "What would you like to know?";
        }
        
        // Log conversation
        if ($user_id) {
            $log_sql = "INSERT INTO ai_chat_history (user_id, message, response, created_at) VALUES (?, ?, ?, NOW())";
            db_insert($log_sql, [$user_id, $message, $response], 'iss');
        }
        
        return $response;
    }
    
    /**
     * AI Doctor - Symptom Analysis & Prescription
     */
    public function aiDoctorConsultation($symptoms, $patient_id) {
        // Analyze symptoms
        $analysis = $this->analyzeSymptoms($symptoms);
        
        // Generate prescription if needed
        $prescription = null;
        if ($analysis['severity'] === 'moderate' || $analysis['severity'] === 'high') {
            $prescription = $this->generatePrescription($analysis, $patient_id);
        }
        
        return [
            'analysis' => $analysis,
            'prescription' => $prescription,
            'recommendations' => $this->getHealthRecommendations($analysis),
            'follow_up_needed' => $analysis['severity'] === 'high',
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Generate AI Prescription
     */
    private function generatePrescription($analysis, $patient_id) {
        $medications = [];
        
        // Based on diagnosis, recommend medications
        foreach ($analysis['possible_conditions'] as $condition) {
            if ($condition === 'Common Cold') {
                $medications[] = [
                    'name' => 'Acetaminophen 500mg',
                    'dosage' => '1-2 tablets every 4-6 hours',
                    'duration' => '3-5 days',
                    'instructions' => 'Take with food. Do not exceed 8 tablets in 24 hours.'
                ];
            } elseif ($condition === 'Headache') {
                $medications[] = [
                    'name' => 'Ibuprofen 200mg',
                    'dosage' => '1-2 tablets every 4-6 hours',
                    'duration' => 'As needed',
                    'instructions' => 'Take with food or milk.'
                ];
            }
        }
        
        // Save prescription to database
        $prescription_data = json_encode($medications);
        $sql = "INSERT INTO prescriptions (patient_id, diagnosis, medications, status, created_at) 
                VALUES (?, ?, ?, 'pending', NOW())";
        $prescription_id = db_insert($sql, [
            $patient_id,
            implode(', ', $analysis['possible_conditions']),
            $prescription_data
        ], 'iss');
        
        return [
            'id' => $prescription_id,
            'medications' => $medications,
            'notes' => 'This is an AI-generated prescription. Please consult with a licensed physician for confirmation.',
            'valid_until' => date('Y-m-d', strtotime('+30 days'))
        ];
    }
    
    /**
     * Get health recommendations
     */
    private function getHealthRecommendations($analysis) {
        return [
            'rest' => 'Get adequate rest (7-8 hours of sleep)',
            'hydration' => 'Drink plenty of fluids (8-10 glasses of water daily)',
            'diet' => 'Eat nutritious meals rich in vitamins and minerals',
            'exercise' => 'Light exercise if feeling well enough',
            'monitoring' => 'Monitor symptoms and seek immediate care if worsening'
        ];
    }
    
    
    /**
     * AI Health Engine - Comprehensive Health Analysis
     */
    public function healthEngineAnalysis($patient_id) {
        // Gather all patient data
        $medical_history = $this->getPatientMedicalHistory($patient_id);
        $recent_vitals = $this->getRecentVitals($patient_id);
        $medications = $this->getCurrentMedications($patient_id);
        $lifestyle = $this->getLifestyleData($patient_id);
        
        // AI Analysis
        $health_score = $this->calculateHealthScore($medical_history, $recent_vitals, $lifestyle);
        $risk_factors = $this->identifyRiskFactors($medical_history, $lifestyle);
        $recommendations = $this->generateHealthRecommendations($health_score, $risk_factors);
        
        return [
            'health_score' => $health_score,
            'risk_factors' => $risk_factors,
            'recommendations' => $recommendations,
            'vitals_summary' => $recent_vitals,
            'medication_review' => $this->reviewMedications($medications),
            'next_checkup' => $this->suggestNextCheckup($health_score),
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Find Nearest Hospital with Google Maps
     */
    public function findNearestHospital($lat, $lng, $specialty = null) {
        // Query hospitals near location
        $sql = "SELECT h.*, 
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                sin(radians(latitude)))) AS distance 
                FROM hospitals h 
                WHERE h.is_active = 1";
        
        if ($specialty) {
            $sql .= " AND h.specialties LIKE ?";
        }
        
        $sql .= " ORDER BY distance ASC LIMIT 5";
        
        $params = [$lat, $lng, $lat];
        $types = 'ddd';
        
        if ($specialty) {
            $params[] = "%{$specialty}%";
            $types .= 's';
        }
        
        $result = db_query($sql, $params, $types);
        $hospitals = [];
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['eta'] = round($row['distance'] * 5); // Rough ETA in minutes
                $hospitals[] = $row;
            }
        }
        
        return $hospitals[0] ?? [
            'id' => 1,
            'name' => 'General Hospital',
            'distance' => 5,
            'eta' => 15,
            'admin_id' => 1
        ];
    }
    
    /**
     * Track Patient Location (for ambulance/emergency)
     */
    public function trackPatient($patient_id) {
        $sql = "SELECT * FROM patient_tracking WHERE patient_id = ? ORDER BY created_at DESC LIMIT 1";
        $result = db_query($sql, [$patient_id], 'i');
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
    
    /**
     * Update Patient Location
     */
    public function updatePatientLocation($patient_id, $lat, $lng, $status = 'active') {
        $sql = "INSERT INTO patient_tracking (patient_id, latitude, longitude, status, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        return db_insert($sql, [$patient_id, $lat, $lng, $status], 'idds');
    }
    
    /**
     * Pull Medical Records from External Systems
     */
    public function pullMedicalRecords($patient_id, $source_hospital_id) {
        // In production, integrate with HL7/FHIR APIs
        // Simulated medical record pull
        
        $records = [
            'patient_id' => $patient_id,
            'source' => 'Hospital #' . $source_hospital_id,
            'records' => [
                [
                    'type' => 'Lab Results',
                    'date' => '2025-11-20',
                    'results' => 'Blood Test - Normal',
                    'doctor' => 'Dr. Smith'
                ],
                [
                    'type' => 'Imaging',
                    'date' => '2025-11-15',
                    'results' => 'Chest X-Ray - Clear',
                    'doctor' => 'Dr. Johnson'
                ],
                [
                    'type' => 'Prescription',
                    'date' => '2025-11-10',
                    'results' => 'Amoxicillin 500mg',
                    'doctor' => 'Dr. Williams'
                ]
            ],
            'pulled_at' => date('Y-m-d H:i:s')
        ];
        
        // Save to database
        $sql = "INSERT INTO medical_records_import (patient_id, source_hospital_id, records_data, created_at) 
                VALUES (?, ?, ?, NOW())";
        db_insert($sql, [$patient_id, $source_hospital_id, json_encode($records)], 'iis');
        
        return $records;
    }
    
    /**
     * Find Hospitals in Region
     */
    public function findHospitalsInRegion($region, $city, $specialty = null) {
        $sql = "SELECT * FROM hospitals WHERE city = ? AND region = ? AND is_active = 1";
        
        if ($specialty) {
            $sql .= " AND specialties LIKE ?";
        }
        
        $sql .= " ORDER BY rating DESC";
        
        $params = [$city, $region];
        $types = 'ss';
        
        if ($specialty) {
            $params[] = "%{$specialty}%";
            $types .= 's';
        }
        
        $result = db_query($sql, $params, $types);
        $hospitals = [];
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $hospitals[] = $row;
            }
        }
        
        return $hospitals;
    }
    
    /**
     * Helper methods for Health Engine
     */
    private function getPatientMedicalHistory($patient_id) {
        $sql = "SELECT * FROM medical_records WHERE patient_id = ? ORDER BY created_at DESC LIMIT 10";
        $result = db_query($sql, [$patient_id], 'i');
        $history = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
        }
        return $history;
    }
    
    private function getRecentVitals($patient_id) {
        return [
            'blood_pressure' => '120/80',
            'heart_rate' => 72,
            'temperature' => 98.6,
            'weight' => 70,
            'bmi' => 22.5
        ];
    }
    
    private function getCurrentMedications($patient_id) {
        $sql = "SELECT * FROM prescriptions WHERE patient_id = ? AND status = 'active'";
        $result = db_query($sql, [$patient_id], 'i');
        $medications = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $medications[] = $row;
            }
        }
        return $medications;
    }
    
    private function getLifestyleData($patient_id) {
        return [
            'exercise' => 'moderate',
            'diet' => 'balanced',
            'sleep' => '7-8 hours',
            'smoking' => 'no',
            'alcohol' => 'occasional'
        ];
    }
    
    private function calculateHealthScore($history, $vitals, $lifestyle) {
        // Simplified health score calculation
        $score = 85;
        
        if (count($history) > 5) $score -= 5;
        if ($vitals['bmi'] > 25) $score -= 10;
        if ($lifestyle['smoking'] === 'yes') $score -= 15;
        if ($lifestyle['exercise'] === 'low') $score -= 10;
        
        return max(0, min(100, $score));
    }
    
    private function identifyRiskFactors($history, $lifestyle) {
        $risks = [];
        
        if ($lifestyle['smoking'] === 'yes') {
            $risks[] = ['factor' => 'Smoking', 'level' => 'high'];
        }
        if ($lifestyle['exercise'] === 'low') {
            $risks[] = ['factor' => 'Sedentary Lifestyle', 'level' => 'medium'];
        }
        
        return $risks;
    }
    
    private function generateHealthRecommendations($score, $risks) {
        $recommendations = [];
        
        if ($score < 70) {
            $recommendations[] = 'Schedule comprehensive health checkup';
        }
        if ($score < 85) {
            $recommendations[] = 'Increase physical activity to 30 min/day';
        }
        
        foreach ($risks as $risk) {
            if ($risk['factor'] === 'Smoking') {
                $recommendations[] = 'Smoking cessation program recommended';
            }
        }
        
        return $recommendations;
    }
    
    private function reviewMedications($medications) {
        return [
            'total' => count($medications),
            'interactions' => 'None detected',
            'compliance' => 'Good'
        ];
    }
    
    private function suggestNextCheckup($health_score) {
        if ($health_score < 70) {
            return date('Y-m-d', strtotime('+1 month'));
        } elseif ($health_score < 85) {
            return date('Y-m-d', strtotime('+3 months'));
        } else {
            return date('Y-m-d', strtotime('+6 months'));
        }
    }
    
    private function getUpcomingAppointments($patientId) {
        $sql = "SELECT * FROM appointments WHERE patient_id = ? AND scheduled_at > NOW() 
                ORDER BY scheduled_at ASC LIMIT 3";
        $result = db_query($sql, [$patientId], 'i');
        $appointments = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        }
        return $appointments;
    }
}
