<?php

namespace App\Models;

use Exception;
use App\Notifications\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable implements CanResetPassword
{
    use Notifiable;

    protected $fillable = [
        'email',
        'password',
        'customer_name',
        'customer_cpf',
        'customer_gender'
    ];
    protected $guard = 'customer';



    public function verifyEmail($email)
    {
        $response = $this::where('email', $email)
            ->get();

        if (count($response) > 0) {

            return [
                'errors' => false,
                'message' => 'O e-mail existe!'
            ];
        } else {
            throw new Exception('O email não foi encontrado');
            return false;
        }
    }

    public function register($request)
    {
        return $this::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'customer_name' => $request->customer_name,
        ]);
    }

    public function updateCustomer($customerData)
    {
        $user = Auth::user();

        $dbUser = $this::find($user->id);
        $dbUser->customer_name = $customerData->name;
        $dbUser->customer_cpf = $customerData->cpf;
        $dbUser->customer_gender = $customerData->gender;
        $dbUser->save();
        return true;
    }

    public function updatePassword($data)
    {
        $user = Auth::user();
        $dbUser = $this::find($user->id);
        $dbUser->password = Hash::make($data->password);
        $dbUser->save();
        return true;
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new PasswordReset($token));
    }

    /**
     * Get all of the orders for the Customer
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Sale::class, 'customer_id', 'id');
    }
    public function ordersExisting(): HasMany
    {
        return $this->hasMany(Sale::class, 'customer_id', 'id')->where('sale_status', '>', 0);
    }
}
