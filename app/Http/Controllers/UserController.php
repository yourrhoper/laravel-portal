<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Формат логина как в Telegram: 5-32 символа, латинские буквы, цифры и «_»,
    // начинается с буквы, не заканчивается на «_». Регистр не важен (храним в нижнем).
    private const USERNAME_REGEX = '/^[a-z][a-z0-9_]{3,30}[a-z0-9]$/';

    // приводим введённый логин к единому виду: без пробелов, без «@», в нижнем регистре
    private function normalizeUsername(?string $value): string
    {
        return mb_strtolower(ltrim(trim((string) $value), '@'));
    }

    // --- регистрация ---

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        // нормализуем ДО проверки: «@My_Name» станет «my_name», и проверка уникальности сработает без учёта регистра
        $request->merge(['username' => $this->normalizeUsername($request->username)]);

        $request->validate([
            'name' => 'required',
            'username' => ['required', 'regex:' . self::USERNAME_REGEX, 'unique:users,username'],
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed', // поле password_confirmation должно совпадать
        ], [
            'username.required' => 'Укажите логин.',
            'username.regex' => 'Логин: 5-32 символа, латинские буквы, цифры и «_», начинается с буквы, не заканчивается на «_».',
            'username.unique' => 'Этот логин уже занят.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        session()->flash('success', 'Регистрация пройдена');
        Auth::login($user); // сразу входим под новым пользователем

        return redirect()->route('home');
    }

    // --- вход ---

    public function loginForm()
    {
        return view('user.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',    // одно поле: email или логин
            'password' => 'required',
        ], [
            'login.required' => 'Введите email или логин.',
            'password.required' => 'Введите пароль.',
        ]);

        $login = trim($request->login);

        // Определяем, что ввёл пользователь. В логине нет «@» в середине, поэтому строка в формате email
        // не может оказаться логином, и наоборот: путаницы быть не может, скрытые поля не нужны.
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $credentials = ['email' => $login];
        } else {
            $credentials = ['username' => $this->normalizeUsername($login)];
        }
        $credentials['password'] = $request->password;

        // attempt() ищет пользователя по email или username и сверяет пароль с хешем в базе
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // новый id сессии после входа

            session()->flash('success', 'Вы вошли в систему');

            // и админ, и обычный пользователь попадают на главную (в админку ведёт ссылка в шапке)
            return redirect()->route('home');
        }

        return redirect()->back()->withInput($request->only('login'))->with('error', 'Неверный логин или пароль');
    }

    // --- выход ---

    public function logout(Request $request)
    {
        Auth::logout();                          // снимаем авторизацию
        $request->session()->invalidate();       // уничтожаем сессию целиком
        $request->session()->regenerateToken();  // новый CSRF-токен

        // сообщение кладём уже в НОВУЮ сессию, иначе оно пропало бы вместе со старой
        session()->flash('success', 'Вы вышли из системы');

        return redirect()->route('home');
    }
}
