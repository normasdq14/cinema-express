<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\VoucherService;

class VoucherController extends BaseController
{
    protected VoucherService $voucherService;

    public function __construct()
    {
        $this->voucherService = new VoucherService();
    }

    public function index()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
        ];

        $vouchers = $this->voucherService->getAllVouchers($filters, 15);

        return view('admin/vouchers/index', [
            'title'       => 'Voucher Management',
            'breadcrumbs' => ['Vouchers' => '#'],
            'vouchers'    => $vouchers,
            'pager'       => $this->voucherService->getPager(),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/vouchers/form', [
            'title'       => 'Add New Voucher',
            'breadcrumbs' => ['Vouchers' => base_url('admin/vouchers'), 'Add New' => '#'],
            'voucher'     => null,
        ]);
    }

    public function store()
    {
        // Validation handled somewhat in model, but we add custom rules here just in case.
        $rules = [
            'code'          => 'required|alpha_numeric|min_length[4]|max_length[20]|is_unique[vouchers.code]',
            'type'          => 'required|in_list[nominal,percentage]',
            'discount_value'=> 'required|numeric|greater_than[0]',
            'quota'         => 'required|integer|greater_than_equal_to[0]',
            'start_date'    => 'required|valid_date',
            'end_date'      => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->voucherService->createVoucher($this->request->getPost());
            return redirect()->to(base_url('admin/vouchers'))->with('success', 'Voucher created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $voucher = $this->voucherService->getVoucherDetail((int) $id);
            return view('admin/vouchers/form', [
                'title'       => 'Edit Voucher',
                'breadcrumbs' => ['Vouchers' => base_url('admin/vouchers'), 'Edit' => '#'],
                'voucher'     => $voucher,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/vouchers'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'code'          => "required|alpha_numeric|min_length[4]|max_length[20]|is_unique[vouchers.code,id,{$id}]",
            'type'          => 'required|in_list[nominal,percentage]',
            'discount_value'=> 'required|numeric|greater_than[0]',
            'quota'         => 'required|integer|greater_than_equal_to[0]',
            'start_date'    => 'required|valid_date',
            'end_date'      => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->voucherService->updateVoucher((int) $id, $this->request->getPost());
            return redirect()->to(base_url('admin/vouchers'))->with('success', 'Voucher updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->voucherService->deleteVoucher((int) $id);
            return redirect()->to(base_url('admin/vouchers'))->with('success', 'Voucher deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/vouchers'))->with('error', $e->getMessage());
        }
    }
}
