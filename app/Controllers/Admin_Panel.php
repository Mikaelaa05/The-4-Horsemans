<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Admin_Panel extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $postModel = new PostModel();
        $userModel = new UserModel();

        $data['reported_posts'] = $postModel->getReportedPosts();
        $data['users'] = $userModel->findAll();

        return view('admin_panel', $data);
    }

    /**
     * Endpoint to handle user administrative actions via AJAX
     */
    public function executeUserAction()
    {
        $userModel = new UserModel();

        $userId = $this->request->getPost('id');
        $action = $this->request->getPost('action'); // warn, unwarn, suspend, unsuspend, ban, unban, delete
        $reason = $this->request->getPost('reason');
        $days = (int) $this->request->getPost('days');
        $hours = (int) $this->request->getPost('hours');
        $mins = (int) $this->request->getPost('minutes');

        $user = $userModel->find($userId);
        if (!$user) {
            return $this->failNotFound('User account not found.');
        }

        // Validate mandatory input reasons unless clearing an active status
        $exemptActions = ['unwarn', 'unsuspend', 'unban', 'delete'];
        if (!in_array($action, $exemptActions) && empty(trim($reason))) {
            return $this->failValidationErrors('A descriptive reason is required to execute this action.');
        }

        $updateData = [];

        switch ($action) {
            case 'warn':
                $updateData = [
                    'status' => 'warned',
                    'penalty_reason' => $reason
                ];
                break;

            case 'unwarn':
            case 'unsuspend':
            case 'unban':
                $updateData = [
                    'status' => 'active',
                    'penalty_reason' => null,
                    'suspension_expires_at' => null
                ];
                break;

            case 'suspend':
                if ($days === 0 && $hours === 0 && $mins === 0) {
                    return $this->failValidationErrors('You must set a valid suspension time duration.');
                }

                // Calculate precise live datetime calculation offset
                $intervalExpr = "+{$days} days +{$hours} hours +{$mins} minutes";
                $expiresAt = date('Y-m-d H:i:s', strtotime($intervalExpr));

                $updateData = [
                    'status' => 'suspended',
                    'penalty_reason' => $reason,
                    'suspension_expires_at' => $expiresAt
                ];
                break;

            case 'ban':
                $updateData = [
                    'status' => 'banned',
                    'penalty_reason' => $reason,
                    'suspension_expires_at' => null
                ];
                break;

            case 'delete':
                $userModel->delete($userId);
                return $this->respondDeleted(['status' => 'success', 'message' => 'Account successfully purged from system.']);
        }

        if (!empty($updateData)) {
            $userModel->update($userId, $updateData);
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'User penalty configuration status synchronized successfully.',
            'nextStatus' => $updateData['status'] ?? 'active'
        ]);
    }
}