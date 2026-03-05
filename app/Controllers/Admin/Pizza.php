<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PizzaModel;

class Pizza extends BaseController
{
    public function index()
    {
        $model = new PizzaModel();
        $data['pizzas'] = $model->findAll();

        return view('admin/store', $data);
    }

    public function add()
    {
        return view('admin/add_pizza');
    }

    public function store()
    {
        $model = new PizzaModel();

        $file = $this->request->getFile('image');

        $imageName = 'default_pizza.jpg';
        if ($file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'images', $imageName);
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'image' => $imageName,
        ];

        if ($model->insert($data)) {
            return redirect()->to(base_url('admin/pizza/store'))->with('success', 'Pizza added successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to add pizza.')->withInput();
        }
    }

    public function edit($id)
    {
        $model = new PizzaModel();
        $data['pizza'] = $model->find($id);

        if (!$data['pizza']) {
            return redirect()->to(base_url('admin/pizza/store'))->with('error', 'Pizza not found.');
        }

        return view('admin/edit_pizza', $data);
    }

    public function update($id)
    {
        $model = new PizzaModel();
        $pizza = $model->find($id);

        if (!$pizza) {
            return redirect()->to(base_url('admin/pizza/store'))->with('error', 'Pizza not found.');
        }

        $file = $this->request->getFile('image');
        $imageName = $pizza['image'];

        if ($file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'images', $imageName);

            // Optional: delete old image if it's not the default one
            if ($pizza['image'] != 'default_pizza.jpg' && file_exists(FCPATH . 'images/' . $pizza['image'])) {
                unlink(FCPATH . 'images/' . $pizza['image']);
            }
        }

        $updateData = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'image' => $imageName,
        ];

        if ($model->update($id, $updateData)) {
            return redirect()->to(base_url('admin/pizza/store'))->with('success', 'Pizza updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update pizza.')->withInput();
        }
    }

    public function delete($id)
    {
        $model = new PizzaModel();

        if ($model->find($id)) {
            if ($model->delete($id)) {
                return redirect()->to(base_url('admin/pizza/store'))->with('success', 'Pizza deleted successfully!');
            } else {
                return redirect()->to(base_url('admin/pizza/store'))->with('error', 'Failed to delete pizza.');
            }
        } else {
            return redirect()->to(base_url('admin/pizza/store'))->with('error', 'Pizza not found.');
        }
    }
}
