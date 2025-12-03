<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\On;

class AuthModal extends Component
{
    public $isOpen = false;
    public $isLoginMode = true; // true = Giriş, false = Kayıt
    public $registerRole = 'user';

    // Form Alanları
    public $name = '';
    public $email = '';
    public $password = '';
    public $remember = false;

    // Başka bileşenlerden bu modalı tetiklemek için dinleyici
    #[On('open-auth-modal')]
    public function open($role = 'user')
    {
        $this->resetErrorBag();
        $this->registerRole = $role;
        $this->isOpen = true;

        if ($role === 'business') {
            $this->isLoginMode = false;
        }
    }

    public function close()
    {
        $this->isOpen = false;
        $this->reset(['name', 'email', 'password']);
    }

    public function toggleMode()
    {
        $this->isLoginMode = !$this->isLoginMode;
        $this->resetErrorBag();
    }

    public function submit()
    {
        if ($this->isLoginMode) {
            $this->login();
        } else {
            $this->register();
        }
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            // Ban kontrolü
            if (auth()->user()->role === 'banned') {
                Auth::logout();
                $this->addError('email', 'Hesabınız askıya alınmıştır.');
                return;
            }

            $this->isOpen = false;
            $this->dispatch('refresh-header'); // Header'ı güncelle (Giriş yapıldı görünsün)
            return redirect(request()->header('Referer')); // BU DOĞRU // Sayfayı yenile
        }

        $this->addError('email', 'E-posta veya şifre hatalı.');
    }

    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->registerRole, // Dinamik rolü kullan
        ]);

        Auth::login($user);
        $this->isOpen = false;
        
        // İşletme ise direkt panele, değilse olduğu sayfaya
        if ($this->registerRole === 'business') {
            return redirect('/admin'); // Filament paneline yönlendir
        }
        
        return redirect(request()->header('Referer')); 
    }

    public function render()
    {
        return view('livewire.auth-modal');
    }
}