<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller;

class Contact extends Controller {
    public function index() { if ($this->request->getMethod() === 'post') { return $this->sendMessage(); } return view('Frontend/Contact'); }
    private function sendMessage() { $name = $this->request->getPost('name'); $email = $this->request->getPost('email'); $phone = $this->request->getPost('phone'); $message = $this->request->getPost('message'); $whatsappNumber = env('WHATSAPP_NUMBER', '6281234567890'); $whatsappMessage = "Nama: $name%0AEmail: $email%0APhone: $phone%0APesan: " . urlencode($message); return redirect()->to("https://wa.me/$whatsappNumber?text=$whatsappMessage")->with('success', 'Redirecting to WhatsApp...'); }
}
