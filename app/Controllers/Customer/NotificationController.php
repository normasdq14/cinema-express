<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\NotificationModel;

class NotificationController extends BaseController
{
    public function markAsRead($id)
    {
        $notifModel = new NotificationModel();
        $notif = $notifModel->find($id);

        if ($notif && $notif->target_user_id == session('userId')) {
            $notifModel->update($id, ['is_read' => 1]);
        }
        
        // If it's an AJAX request, return JSON
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success']);
        }

        return redirect()->back();
    }

    public function markAllAsRead()
    {
        $notifModel = new NotificationModel();
        
        $userId = session('userId');
        
        if ($userId) {
            $notifModel->where('target_user_id', $userId)
                       ->where('is_read', 0)
                       ->set(['is_read' => 1])
                       ->update();
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success']);
        }

        return redirect()->back();
    }
}
