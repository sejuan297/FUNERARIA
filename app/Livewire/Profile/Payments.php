<?php
namespace App\Livewire\Profile;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\FamilyMember;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class Payments extends Component
{
    use WithPagination;

    public $plan = 'basico';
    public $monthly_fee = 0;
    public $active = true;
    public $cancel_reason = '';
    public $lastPaymentId = null;
    public $showReceiptModal = false;

    public function mount()
    {
        if (Schema::hasTable('memberships')) {
            $m = Membership::firstOrCreate(
                ['user_id' => Auth::id()],
                [
                    'plan' => 'basico',
                    'monthly_fee' => 0,
                    'active' => true,
                    'started_at' => now()->toDateString(),
                ]
            );
            $this->plan = $m->plan;
            $this->monthly_fee = $m->monthly_fee;
            $this->active = $m->active;
        }
    }

    public function updateMembership()
    {
        $m = Membership::where('user_id', Auth::id())->firstOrFail();
        $m->update([
            'plan' => $this->plan,
            'monthly_fee' => $this->monthly_fee,
        ]);
        $this->dispatch('notify', message: 'Membresía actualizada');
    }

    public function selectPlan(string $plan, float $fee = 0)
    {
        $this->plan = $plan;
        $this->monthly_fee = $fee;
        $this->updateMembership();
    }

    public function cancelMembership()
    {
        $m = Membership::where('user_id', Auth::id())->firstOrFail();
        $m->update([
            'active' => false,
            'canceled_at' => now()->toDateString(),
            'cancel_reason' => $this->cancel_reason,
        ]);
        $this->active = false;
        $this->dispatch('notify', message: 'Afiliación cancelada');
    }

    public function createManualPayment()
    {
        $m = Membership::where('user_id', Auth::id())->first();
        $amount = $this->monthly_fee ?: 0;
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'membership_id' => $m?->id,
            'reference' => Str::upper(Str::random(10)),
            'paid_at' => Carbon::now()->toDateString(),
            'amount' => $amount,
            'method' => 'manual',
            'status' => 'aprobado',
        ]);
        $this->lastPaymentId = $payment->id;
        $this->showReceiptModal = true;
        $this->dispatch('notify', message: 'Pago registrado');
    }

    public function render()
    {
        $m = Schema::hasTable('memberships')
            ? Membership::where('user_id', Auth::id())->first()
            : null;
        $payments = Schema::hasTable('payments')
            ? Payment::where('user_id', Auth::id())->orderByDesc('paid_at')->paginate(10)
            : new LengthAwarePaginator([], 0, 10, 1);
        $personsCount = Schema::hasTable('family_members')
            ? FamilyMember::where('user_id', Auth::id())->where('type','persona')->count()
            : 0;
        $petsCount = Schema::hasTable('family_members')
            ? FamilyMember::where('user_id', Auth::id())->where('type','mascota')->count()
            : 0;
        return view('livewire.profile.payments', [
            'm' => $m,
            'payments' => $payments,
            'personsCount' => $personsCount,
            'petsCount' => $petsCount,
        ])->layout('layouts.app');
    }
}
