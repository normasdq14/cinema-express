<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\CinemaRegistrationService;

class CinemaRegistrationController extends BaseController
{
    protected CinemaRegistrationService $registrationService;

    public function __construct()
    {
        $this->registrationService = new CinemaRegistrationService();
    }

    public function wizard()
    {
        // Only accessible by users with 'pending' account_status and 'owner' role.
        if (session()->get('account_status') !== 'pending' || !hasRole('owner')) {
            return redirect()->to('/')->with('error', 'Unauthorized access.');
        }

        $regRepo = new \App\Repositories\CinemaRegistrationRepository();
        if ($regRepo->findByUserId(session()->get('userId'))) {
            return redirect()->to('/pending-approval');
        }

        return view('owner/registration_wizard');
    }

    public function submit()
    {
        if (session()->get('account_status') !== 'pending' || !hasRole('owner')) {
            return redirect()->to('/')->with('error', 'Unauthorized access.');
        }

        $rules = [
            'cinema_name'      => 'required|min_length[3]',
            'company_name'     => 'required|min_length[3]',
            'business_license' => 'required',
            'tax_number'       => 'required',
            'contact_phone'    => 'required',
            'address'          => 'required',
            'city'             => 'required',
            'legal_document'   => 'uploaded[legal_document]|ext_in[legal_document,pdf,zip]|max_size[legal_document,5120]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data = $this->request->getPost();
            
            $file = $this->request->getFile('legal_document');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/documents', $newName);
                $data['supporting_docs_url'] = 'uploads/documents/' . $newName;
            }

            $this->registrationService->submitRegistration(session()->get('userId'), $data);
            
            return redirect()->to('/pending-approval')->with('success', 'Registration submitted successfully. Please wait for admin approval.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function pendingApproval()
    {
        if (session()->get('account_status') !== 'pending') {
            return redirect()->to('/');
        }
        return view('auth/pending_approval');
    }
}
