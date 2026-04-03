<?php

namespace App\Controllers;

use App\Models\Tray;

class Trays extends BaseController
{
    protected $trayModel;

    public function __construct()
    {
        $this->trayModel = new Tray();
    }

    /**
     * List trays
     */
    public function index()
    {
        $data = [
            'heading' => 'Trays',
            'trays'   => $this->trayModel->orderBy('tray_code', 'ASC')->findAll()
        ];

        return view('trays/index', $data);
    }

    /**
     * Create form
     */
    public function create()
    {
        return view('trays/create');
    }

    /**
     * Store new tray
     */
    public function store()
    {
        $post = $this->request->getPost();

        if (!$this->trayModel->save($post)) {
            return redirect()->back()->withInput()->with('errors', $this->trayModel->errors());
        }

        return redirect()->route('trays')->with('success', 'Tray created successfully.');
    }

    /**
     * Edit tray
     */
    public function edit($id)
    {
        $tray = $this->trayModel->find($id);

        if (!$tray) {
            return redirect()->route('trays')->with('error', 'Tray not found.');
        }

        return view('trays/edit', ['tray' => $tray]);
    }

    /**
     * Update tray
     */
    public function update($id)
    {
        $post = $this->request->getPost();
        $post['tray_id'] = $id; // required for is_unique rule

        if (!$this->trayModel->save($post)) {
            return redirect()->back()->withInput()->with('errors', $this->trayModel->errors());
        }

        return redirect()->route('trays')->with('success', 'Tray updated successfully.');
    }

    /**
     * Delete tray
     */
    public function delete($id)
    {
        $tray = $this->trayModel->find($id);

        if (!$tray) {
            return redirect()->route('trays')->with('error', 'Tray not found.');
        }

        $this->trayModel->delete($id);

        return redirect()->route('trays')->with('success', 'Tray deleted successfully.');
    }
}