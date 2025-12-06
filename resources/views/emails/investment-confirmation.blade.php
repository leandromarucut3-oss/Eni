@component('mail::message')
# ✅ Investment Confirmation

Hello {{ $user->name }},

Your investment has been successfully processed! Here are the details of your investment:

## Investment Details

@component('mail::panel')
**Package:** {{ $package->name }}

**Investment Amount:** ${{ number_format($investment->amount, 2) }}

**Investment Code:** {{ $investment->investment_code }}

**Daily Return Rate:** {{ $package->daily_shares_rate }}%

**Investment Duration:** {{ $package->effective_days }} days

**Start Date:** {{ $investment->started_at->format('M d, Y H:i A') }}

**Estimated Completion:** {{ $investment->started_at->addDays($package->effective_days)->format('M d, Y') }}

**Total Account Balance:** ${{ number_format($user->accountBalance(), 2) }}
@endcomponent

## Daily Interest

With your investment in the {{ $package->name }} package, you will earn **{{ $package->daily_shares_rate }}% daily** on your investment amount.

**Daily Earning:** ${{ number_format(($investment->amount * $package->daily_shares_rate) / 100, 2) }}

**Estimated Total Return ({{ $package->effective_days }} days):** ${{ number_format(($investment->amount * $package->daily_shares_rate / 100) * $package->effective_days, 2) }}

## Important Information

- Your investment is **automatically activated** and is earning daily returns
- You can track your daily earnings in your dashboard
- The investment will automatically conclude on the estimated completion date
- Funds will be credited back to your account balance upon completion
- For inquiries, please contact our support team

## ⚠️ IMPORTANT NOTICE - SUBMIT YOUR RECEIPT

**Please submit your investment receipt to:** **enifuels@gmail.com**

To ensure your investment is properly documented and processed, you must send:
- Your **Investment Code:** `{{ $investment->investment_code }}`
- Your **Name:** {{ $user->name }}
- Your **Email:** {{ $user->email }}
- A **screenshot or receipt** of this investment confirmation

**Deadline:** Please submit your receipt within **24 hours** of this email.

This is **MANDATORY** for all account balance deposits to ensure compliance and proper record-keeping.

---

## Next Steps

@component('mail::button', ['url' => route('dashboard')])
View Your Dashboard
@endcomponent

Thank you for choosing ENI Investment Platform!

Best regards,

**ENI Investment Team**

@endcomponent
