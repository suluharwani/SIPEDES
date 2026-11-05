<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController {
 public function login(){ return view('auth/login'); }
 public function attempt(){ $rules=['email'=>'required|valid_email','password'=>'required']; if(!$this->validateData($this->request->getPost(),$rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors()); $user=(new UserModel())->where('email',$this->request->getPost('email'))->first(); if(!$user || !password_verify($this->request->getPost('password'),$user['password_hash'])) return redirect()->back()->withInput()->with('error','Email atau kata sandi tidak tepat.'); session()->regenerate(); session()->set(['admin_id'=>$user['id'],'admin_name'=>$user['name']]); return redirect()->to(site_url('admin')); }
 public function logout(){ session()->destroy(); return redirect()->to(site_url())->with('success','Anda telah keluar.'); }
}
