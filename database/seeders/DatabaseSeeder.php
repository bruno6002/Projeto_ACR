use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Dentro de public function run(): void
User::updateOrCreate(
    ['email' => 'admin@loja.pt'],
    [
        'name' => 'Administrador',
        'password' => Hash::make('password'),
        'is_admin' => true,
    ]
);