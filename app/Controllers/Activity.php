<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class Activity extends BaseController
{

    protected $logModel;
    protected $userModel;

    public function __construct()
    {
        $this->logModel = new ActivityLog();
        $this->userModel = new User();
    }
    public function index()
    {
        $perPage = 50;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $offset  = ($page - 1) * $perPage;

        $filters = array_filter([
            'user_id'   => $this->request->getGet('user_id'),
            'date_from' => $this->request->getGet('date_from'),
            'date_to'   => $this->request->getGet('date_to'),
            'search'    => $this->request->getGet('search'),
        ]);

        $total = $this->logModel->countFiltered($filters);
        $logs  = $this->logModel->getWithUsers($filters, $perPage, $offset);

        return view('activity_logs/index', [
            'title'      => 'Activity Logs',
            'heading'    => 'Activity Logs',
            'breadcrumb' => 'Activity Logs',
            'logs'       => $logs,
            'filters'    => $filters,
            'users'      => $this->userModel->findAll(),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => (int) ceil($total / $perPage),
        ]);
    }
}
