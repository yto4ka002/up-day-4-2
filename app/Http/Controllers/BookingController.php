<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function dashboard(Request $request)
    {
        $admin = $request->user()->is_admin;
        $query = Booking::latest('id');
        if ($admin) {
            $query->with('user');
        } else {
            $query->where('user_id', $request->user()->id);
        }
        return view('dashboard', ['admin'=>$admin, 'items'=>$query->paginate(10)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room' => ['required', Rule::in(Booking::ROOMS)],
            'starts_at' => 'required|date_format:Y-m-d\TH:i|after:now',
            'payment' => ['required', Rule::in(Booking::PAYMENTS)],
        ], [
            'required'=>'Заполните все поля.',
            'in'=>'Выберите значение из списка.',
            'starts_at.*'=>'Выберите будущую дату и время.',
        ]);
        Booking::create($data + ['user_id'=>$request->user()->id]);
        return redirect('/dashboard')->with('success','Заявка отправлена на согласование.');
    }

    public function status(Request $request, Booking $item)
    {
        abort_unless($request->user()->is_admin, 403);
        $data = $request->validate(['status'=>['required',Rule::in(Booking::STATUSES)]],
            ['status.*'=>'Выберите допустимый статус.']);
        $item->status = $data['status'];
        $item->save();
        return back()->with('success','Статус обновлён.');
    }

    public function review(Request $request, Booking $item)
    {
        abort_unless($request->user()->id === $item->user_id && $item->status === 'Мероприятие завершено', 403);
        $data = $request->validate(['review'=>'required|string|max:2000'],
            ['review.*'=>'Введите отзыв до 2000 символов.']);
        $item->review = $data['review'];
        $item->save();
        return back()->with('success','Спасибо за отзыв!');
    }
}
