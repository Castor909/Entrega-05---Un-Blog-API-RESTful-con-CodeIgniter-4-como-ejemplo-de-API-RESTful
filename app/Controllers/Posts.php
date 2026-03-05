<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Posts extends ResourceController
{
    protected $modelName = 'App\Models\PostModel';
    protected $format    = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $post = $this->model->find($id);
        
        if ($post === null) {
            return $this->failNotFound('Post not found');
        }
        
        return $this->respond($post);
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        // Validation rules
        $rules = [
            'title'    => 'required|min_length[5]',
            'content'  => 'required|min_length[10]',
            'category' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        
        // Convert tags array to JSON string if present
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }
        
        $id = $this->model->insert($data);
        
        if ($id === false) {
            return $this->fail($this->model->errors());
        }
        
        $post = $this->model->find($id);
        return $this->respondCreated($post);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        
        // Validation rules (less strict for updates)
        $rules = [
            'title'    => 'permit_empty|min_length[5]',
            'content'  => 'permit_empty|min_length[10]',
            'category' => 'permit_empty'
        ];
        
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }
        
        // Check if post exists
        $post = $this->model->find($id);
        if ($post === null) {
            return $this->failNotFound('Post not found');
        }
        
        // Convert tags array to JSON string if present
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }
        
        $result = $this->model->update($id, $data);
        
        if ($result === false) {
            return $this->fail($this->model->errors());
        }
        
        $post = $this->model->find($id);
        return $this->respond($post);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        // Check if post exists
        $post = $this->model->find($id);
        if ($post === null) {
            return $this->failNotFound('Post not found');
        }
        
        $result = $this->model->delete($id);
        
        if ($result === false) {
            return $this->fail('Failed to delete post');
        }
        
        return $this->respondDeleted(['message' => 'Post deleted successfully']);
    }
    
    /**
     * Search posts by term in title, content, or category.
     *
     * @return ResponseInterface
     */
    public function search()
    {
        $term = $this->request->getGet('term');
        
        if (empty($term)) {
            return $this->fail('Search term is required');
        }
        
        $posts = $this->model
            ->like('title', $term)
            ->orLike('content', $term)
            ->orLike('category', $term)
            ->findAll();
        
        return $this->respond($posts);
    }
}
