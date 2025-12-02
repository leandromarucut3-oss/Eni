/**
 * Real-time Updates Module
 * Handles live balance updates, interest accrual, and notifications
 */
class RealtimeUpdater {
    constructor(userId, checkInterval = 5000) {
        this.userId = userId;
        this.checkInterval = checkInterval;
        this.lastBalance = 0;
        this.lastInterest = 0;
        this.isRunning = false;
    }

    start() {
        if (this.isRunning) return;
        this.isRunning = true;
        this.poll();
    }

    stop() {
        this.isRunning = false;
    }

    async poll() {
        if (!this.isRunning) return;

        try {
            const response = await fetch(`/api/user/realtime-data?user_id=${this.userId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const data = await response.json();
                this.processUpdate(data);
            }
        } catch (error) {
            console.error('Realtime update error:', error);
        }

        // Schedule next poll
        if (this.isRunning) {
            setTimeout(() => this.poll(), this.checkInterval);
        }
    }

    processUpdate(data) {
        // Update balance if changed
        if (data.account_balance && data.account_balance !== this.lastBalance) {
            const change = data.account_balance - this.lastBalance;
            if (change > 0) {
                window.showToast(
                    'Balance Updated',
                    `+$${change.toFixed(2)} added to your account`,
                    'success',
                    3000
                );
            }
            this.lastBalance = data.account_balance;
        }

        // Show achievement notifications
        if (data.new_achievements && data.new_achievements.length > 0) {
            data.new_achievements.forEach(achievement => {
                ToastNotification.achievement(
                    achievement.badge_name,
                    achievement.level,
                    5000
                );
            });
        }

        // Show interest notifications
        if (data.daily_interest && data.daily_interest > 0 && data.daily_interest !== this.lastInterest) {
            window.showToast(
                'Interest Earned',
                `+$${data.daily_interest.toFixed(2)} from your investments`,
                'interest',
                3000
            );
            this.lastInterest = data.daily_interest;
        }

        // Show referral notifications
        if (data.new_referrals && data.new_referrals.length > 0) {
            data.new_referrals.forEach(referral => {
                ToastNotification.referral(
                    referral.referrer_name,
                    referral.bonus_amount,
                    5000
                );
            });
        }
    }
}

// Initialize realtime updater when page loads
document.addEventListener('DOMContentLoaded', function() {
    const userId = document.querySelector('[data-user-id]')?.dataset.userId;
    if (userId) {
        const updater = new RealtimeUpdater(userId, 5000);
        updater.start();
        window.realtimeUpdater = updater;
    }
});
