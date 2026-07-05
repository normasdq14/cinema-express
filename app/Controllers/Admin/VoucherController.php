<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\VoucherService;
use App\Repositories\MovieRepository;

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

        $headerActions = '';
        if (can('vouchers.create')) {
            $headerActions = '
                <a href="'.base_url('admin/vouchers/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add Voucher
                </a>
            ';
        }

        return view('admin/vouchers/index', [
            'title'          => 'Voucher Management',
            'breadcrumbs'    => ['Vouchers' => '#'],
            'header_actions' => $headerActions,
            'vouchers'       => $vouchers,
            'pager'          => $this->voucherService->getPager(),
            'filters'        => $filters,
        ]);
    }

    public function show($id)
    {
        try {
            $data = $this->voucherService->getVoucherWithHistory((int) $id);
            $headerActions = '';
            if (can('vouchers.edit')) {
                $headerActions .= '
                    <a href="'.base_url('admin/vouchers/edit/'.$id).'" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                ';
            }
            $headerActions .= '
                <a href="'.base_url('admin/vouchers').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/vouchers/show', [
                'title'          => 'Voucher Detail',
                'breadcrumbs'    => ['Vouchers' => base_url('admin/vouchers'), 'Detail' => '#'],
                'header_actions' => $headerActions,
                'voucher'        => $data['voucher'],
                'history'        => $data['history'],
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/vouchers'))->with('error', $e->getMessage());
        }
    }

    public function create()
    {
        $movieRepo = new MovieRepository();
        $movies = $movieRepo->findAll();

        $headerActions = '
            <a href="'.base_url('admin/vouchers').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/vouchers/form', [
            'title'          => 'Add New Voucher',
            'breadcrumbs'    => ['Vouchers' => base_url('admin/vouchers'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'voucher'        => null,
            'movies'         => $movies,
        ]);
    }

    public function store()
    {
        $rules = [
            'code'               => 'required|alpha_numeric|is_unique[vouchers.code]|min_length[3]|max_length[20]',
            'status'             => 'required|in_list[active,inactive]',
            'voucher_type'       => 'required|in_list[public_code,claim_required]',
            'type'               => 'required|in_list[percentage,fixed]',
            'discount_value'     => 'required|numeric|greater_than[0]',
            'max_discount'       => 'permit_empty|numeric',
            'min_purchase'       => 'permit_empty|numeric',
            'usage_limit'        => 'permit_empty|integer',
            'claim_limit'        => 'permit_empty|integer',
            'usage_per_user'     => 'permit_empty|integer',
            'first_booking_only' => 'permit_empty|in_list[0,1]',
            'movie_id'           => 'permit_empty|integer',
            'start_date'         => 'required|valid_date',
            'end_date'           => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $id = $this->voucherService->createVoucher($this->request->getPost());
            return redirect()->to(base_url('admin/vouchers/' . $id))->with('success', 'Voucher created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $voucher   = $this->voucherService->getVoucherDetail((int) $id);
            $movieRepo = new MovieRepository();
            $movies    = $movieRepo->findAll();

            return view('admin/vouchers/form', [
                'title'       => 'Edit Voucher',
                'breadcrumbs' => ['Vouchers' => base_url('admin/vouchers'), 'Edit' => '#'],
                'voucher'     => $voucher,
                'movies'      => $movies,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/vouchers'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'code'               => "required|alpha_numeric|is_unique[vouchers.code,id,{$id}]|min_length[3]|max_length[20]",
            'status'             => 'required|in_list[active,inactive]',
            'voucher_type'       => 'required|in_list[public_code,claim_required]',
            'type'               => 'required|in_list[percentage,fixed]',
            'discount_value'     => 'required|numeric|greater_than[0]',
            'max_discount'       => 'permit_empty|numeric',
            'min_purchase'       => 'permit_empty|numeric',
            'usage_limit'        => 'permit_empty|integer',
            'claim_limit'        => 'permit_empty|integer',
            'usage_per_user'     => 'permit_empty|integer',
            'first_booking_only' => 'permit_empty|in_list[0,1]',
            'movie_id'           => 'permit_empty|integer',
            'start_date'         => 'required|valid_date',
            'end_date'           => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->voucherService->updateVoucher((int) $id, $this->request->getPost());
            return redirect()->to(base_url('admin/vouchers/' . $id))->with('success', 'Voucher updated successfully.');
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
