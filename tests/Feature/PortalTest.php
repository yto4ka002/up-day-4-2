<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal(): void
    {
        $this->seed();
        $this->get('/dashboard')->assertRedirect('/');
        $this->post('/', ['login'=>'Admin26','password'=>'wrong'])->assertSessionHasErrors('login');
        $this->post('/register', ['login'=>'abc','password'=>'short'])->assertSessionHasErrors(['login','password','phone']);
        $this->post('/register', [
            'login'=>'Student7','name'=>'Иван Сидоров','phone'=>'+79001234567',
            'email'=>'test@example.org','password'=>'example123',
        ])->assertRedirect('/dashboard');
        $student = User::whereLogin('Student7')->firstOrFail();
        $this->get('/apply')->assertOk();
        $data = ['room'=>Booking::ROOMS[0],'payment'=>Booking::PAYMENTS[0]];
        $this->post('/apply', $data + ['starts_at'=>'2001-01-01'])->assertSessionHasErrors('starts_at');
        $this->post('/apply', $data + ['starts_at'=>now()->addDay()->format('Y-m-d\TH:i')])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertSee('Новая');
        $this->post('/status/1',['status'=>'Мероприятие назначено'])->assertForbidden();
        $this->post('/review/1',['review'=>'Рано'])->assertForbidden();
        $this->post('/logout');
        $this->post('/', ['login'=>'Admin26','password'=>'Demo20'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertSee('Иван Сидоров');
        $this->post('/status/1',['status'=>'Мероприятие назначено'])->assertRedirect();
        $this->assertDatabaseHas('bookings',['status'=>'Мероприятие назначено']);
        $this->post('/status/1',['status'=>'Мероприятие завершено'])->assertRedirect();
        $this->post('/review/1',['review'=>'Чужой'])->assertForbidden();
        $this->actingAs($student)->post('/review/1',['review'=>'Спасибо'])->assertRedirect();
        $this->get('/dashboard')->assertSee('Спасибо');
    }
}
