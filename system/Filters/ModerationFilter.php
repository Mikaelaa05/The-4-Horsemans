<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class ModerationFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId = $session->get('user_id'); // Matches your active login session key variable name

        if (!$userId) {
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return;
        }

        $currentStatus = $user['status'] ?? 'active';

        // Check if a suspension has expired natively
        if ($currentStatus === 'suspended' && !empty($user['suspension_expires_at'])) {
            if (strtotime($user['suspension_expires_at']) <= time()) {
                // Time window cleared! Automatically restore user account parameters
                $userModel->update($userId, [
                    'status' => 'active',
                    'penalty_reason' => null,
                    'suspension_expires_at' => null
                ]);
                $currentStatus = 'active';
                $session->remove('moderation_warning');
            }
        }

        // Intercept blocked states (Suspended or Banned)
        if (in_array($currentStatus, ['suspended', 'banned'])) {
            $data = [
                'status' => $currentStatus,
                'reason' => $user['penalty_reason'],
                'expires_at' => $user['suspension_expires_at']
            ];

            // Cleanly render the penalty block view layout page structural design
            // using the framework's standard response system instead of raw echo/exit
            $response = response()->setBody(view('errors/penalty_blocked', $data));
            return $response;
        }

        // If the user is warned, pass persistent session data to render warning notifications cleanly
        if ($currentStatus === 'warned') {
            $session->set('moderation_warning', $user['penalty_reason']);
        } else {
            $session->remove('moderation_warning');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No execution steps needed after processing pipeline
    }
}