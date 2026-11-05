<?php
namespace App\Controllers;
use App\Models\PageModel; use App\Models\PostModel;
class PublicSite extends BaseController {
 public function home(){ return view('public/home',['pages'=>(new PageModel())->where('status','published')->findAll(),'posts'=>(new PostModel())->where('status','published')->orderBy('published_at','DESC')->findAll(3)]); }
 public function page(string $slug){ $page=(new PageModel())->where(['slug'=>$slug,'status'=>'published'])->first(); if(!$page) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); return view('public/page',['page'=>$page]); }
 public function posts(){ $model=new PostModel(); return view('public/posts',['posts'=>$model->where('status','published')->orderBy('published_at','DESC')->paginate(9),'pager'=>$model->pager]); }
 public function post(string $slug){ $post=(new PostModel())->where(['slug'=>$slug,'status'=>'published'])->first(); if(!$post) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); return view('public/post',['post'=>$post]); }
}
