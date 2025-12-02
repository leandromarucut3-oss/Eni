<!-- Toast Notification System -->
<div id="toastContainer" class="fixed bottom-4 right-4 z-50 space-y-3 max-w-sm"></div>

<script>
    class ToastNotification {
        constructor(title, message = '', type = 'info', duration = 4000, actionUrl = null) {
            this.title = title;
            this.message = message;
            this.type = type; // 'success', 'error', 'info', 'warning', 'achievement'
            this.duration = duration;
            this.actionUrl = actionUrl;
            this.show();
        }

        getColor() {
            const colors = {
                'success': 'green',
                'error': 'red',
                'info': 'blue',
                'warning': 'yellow',
                'achievement': 'amber',
                'interest': 'green',
                'referral': 'purple'
            };
            return colors[this.type] || 'gray';
        }

        getIcon() {
            const icons = {
                'success': 'fa-check-circle',
                'error': 'fa-exclamation-circle',
                'info': 'fa-info-circle',
                'warning': 'fa-warning',
                'achievement': 'fa-trophy',
                'interest': 'fa-coins',
                'referral': 'fa-gift'
            };
            return icons[this.type] || 'fa-bell';
        }

        show() {
            const container = document.getElementById('toastContainer');
            const color = this.getColor();
            const icon = this.getIcon();

            const toast = document.createElement('div');
            toast.className = `toast-notification bg-${color}-900/90 border border-${color}-500/50 text-white rounded-lg shadow-lg p-4 backdrop-blur-sm animate-slide-in flex items-start space-x-4`;
            toast.innerHTML = `
                <div class="flex-shrink-0 text-${color}-400 text-xl">
                    <i class="fas ${icon}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-sm">${this.title}</h4>
                    ${this.message ? `<p class="text-xs text-gray-300 mt-1">${this.message}</p>` : ''}
                    ${this.actionUrl ? `<a href="${this.actionUrl}" class="text-xs text-${color}-300 hover:text-${color}-200 mt-2 inline-block font-medium">View →</a>` : ''}
                </div>
                <button class="flex-shrink-0 text-gray-400 hover:text-white transition-colors" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;

            container.appendChild(toast);

            // Auto-remove after duration
            setTimeout(() => {
                toast.classList.add('animate-slide-out');
                setTimeout(() => toast.remove(), 300);
            }, this.duration);
        }

        static achievement(badgeName, level, duration = 5000) {
            return new ToastNotification(
                `🎉 Achievement Unlocked!`,
                `You earned "${badgeName}" - Level ${level}`,
                'achievement',
                duration
            );
        }

        static interest(amount, duration = 3000) {
            return new ToastNotification(
                `Interest Earned`,
                `+$${parseFloat(amount).toFixed(2)} added to your balance`,
                'interest',
                duration
            );
        }

        static referral(name, amount, duration = 5000) {
            return new ToastNotification(
                `Referral Bonus!`,
                `${name} made an investment. You earned +$${parseFloat(amount).toFixed(2)}`,
                'referral',
                duration
            );
        }

        static success(title, message = '', duration = 3000) {
            return new ToastNotification(title, message, 'success', duration);
        }

        static error(title, message = '', duration = 4000) {
            return new ToastNotification(title, message, 'error', duration);
        }
    }

    // Global function to trigger toasts
    window.showToast = (title, message = '', type = 'info', duration = 4000, actionUrl = null) => {
        new ToastNotification(title, message, type, duration, actionUrl);
    };
</script>

<style>
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(400px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(400px);
        }
    }

    .animate-slide-in {
        animation: slideIn 0.3s ease-out;
    }

    .animate-slide-out {
        animation: slideOut 0.3s ease-in;
    }
</style>
