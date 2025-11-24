<?php

namespace App\Services;

class AgentService
{
    public function processTask($task, $userId)
    {
        // Simple NLP-like keyword matching for "Agentic" behavior
        $task = strtolower($task);

        if (strpos($task, 'schedule') !== false && strpos($task, 'appointment') !== false) {
            return $this->scheduleAppointment($task, $userId);
        }

        if (strpos($task, 'remind') !== false) {
            return $this->createReminder($task, $userId);
        }

        if (strpos($task, 'call') !== false) {
            return $this->initiateCall($task, $userId);
        }

        return "I'm not sure how to help with that yet. Try 'Schedule appointment' or 'Remind me to take pills'.";
    }

    private function scheduleAppointment($task, $userId)
    {
        // Mock scheduling logic
        return "I've started the process to schedule an appointment. Please select a doctor from the list.";
    }

    private function createReminder($task, $userId)
    {
        // Extract time (very basic)
        $time = 'tomorrow morning'; // default
        if (strpos($task, 'at') !== false) {
            $parts = explode('at', $task);
            $time = end($parts);
        }
        
        // Save to DB (mock)
        // DB::insert('reminders', ...);

        return "Reminder set for $time.";
    }

    private function initiateCall($task, $userId)
    {
        return "Starting video call interface...";
    }
}
