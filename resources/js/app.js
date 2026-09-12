import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Listen for admin order notifications
window.Echo.channel("admin-orders").listen(".order.created", (event) => {
    console.log("New Order Notification:", event);

    // Show desktop notification
    if (Notification.permission === "granted") {
        new Notification("🛒 New Order!", {
            body: `${event.customer_name} placed an order for ${event.total} BDT`,
            icon: "/images/notification-icon.png",
            tag: "new-order-" + event.order_id,
        });
    }

    // Show toast notification
    showToastNotification(event);

    // Update order counter
    updateOrderCounter();

    // Play notification sound
    playNotificationSound();
});

// Listen for admin notifications (multiple types)
window.Echo.channel("admin-notifications").listen(
    ".admin.notification",
    (event) => {
        console.log("Admin Notification:", event);

        showToastNotification({
            message: event.message,
            type: event.type,
            icon: event.icon,
            data: event.data,
        });

        // Play notification sound for important events
        if (event.type === "warning" || event.type === "error") {
            playNotificationSound("urgent");
        }
    },
);

// ============================================
// REAL-TIME NOTIFICATIONS FOR USERS
// ============================================

// Only if user is logged in
if (document.querySelector('meta[name="user-id"]')) {
    const userId = document.querySelector('meta[name="user-id"]').content;

    window.Echo.private(`user.${userId}`).listen(
        ".user.notification",
        (event) => {
            console.log("User Notification:", event);

            showUserNotification(event);
        },
    );
}

// ============================================
// NOTIFICATION HELPER FUNCTIONS
// ============================================

function showToastNotification(event) {
    // Using your preferred toast library (Bootstrap Toast, Toastr, etc.)
    const toastContainer = document.getElementById("toast-container");
    if (!toastContainer) return;

    const toast = document.createElement("div");
    toast.className = `toast-notification toast-${event.type || "info"}`;
    toast.innerHTML = `
        <div class="toast-icon">${event.icon || "📢"}</div>
        <div class="toast-content">
            <div class="toast-title">${event.message}</div>
            ${
                event.data && event.data.order_id
                    ? `
                <div class="toast-details">
                    <span>Order: #${event.data.order_id}</span>
                    ${event.data.total ? `<span>Amount: ${event.data.total} BDT</span>` : ""}
                </div>
            `
                    : ""
            }
            <div class="toast-time">${new Date().toLocaleTimeString()}</div>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">×</button>
    `;

    toastContainer.prepend(toast);

    // Auto remove after 10 seconds
    setTimeout(() => {
        toast.classList.add("fade-out");
        setTimeout(() => toast.remove(), 300);
    }, 10000);
}

function showUserNotification(event) {
    const container = document.getElementById("user-notifications");
    if (!container) return;

    const notification = document.createElement("div");
    notification.className = "user-notification-item";
    notification.innerHTML = `
        <div class="notification-message">${event.message}</div>
        <div class="notification-time">${event.time}</div>
    `;

    container.prepend(notification);
    updateNotificationCount();
}

function updateOrderCounter() {
    const counter = document.getElementById("order-counter");
    if (counter) {
        let count = parseInt(counter.textContent) || 0;
        count++;
        counter.textContent = count;
        counter.classList.add("pulse");
        setTimeout(() => counter.classList.remove("pulse"), 1000);
    }
}

function playNotificationSound(type = "default") {
    try {
        const audio = new Audio(`/sounds/notification-${type}.mp3`);
        audio.play().catch((e) => console.log("Audio play failed:", e));
    } catch (e) {
        console.log("Audio not available");
    }
}

// Request notification permission
if ("Notification" in window && Notification.permission !== "granted") {
    Notification.requestPermission();
}

// ============================================
// HTML STRUCTURE FOR ADMIN PANEL
// ============================================
/*
Add this to your admin layout:

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Order Counter -->
<span id="order-counter" class="badge bg-danger">0</span>

<!-- User ID for authentication -->
<meta name="user-id" content="{{ auth()->id() }}">
*/

// ============================================
// CSS STYLES (Add to your CSS file)
// ============================================
/*
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 400px;
    width: 100%;
}

.toast-notification {
    display: flex;
    align-items: flex-start;
    background: white;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    animation: slideInRight 0.5s ease;
    border-left: 4px solid #3490dc;
}

.toast-notification.toast-success {
    border-left-color: #38c172;
}

.toast-notification.toast-warning {
    border-left-color: #ffed4a;
}

.toast-notification.toast-error {
    border-left-color: #e3342f;
}

.toast-notification .toast-icon {
    font-size: 24px;
    margin-right: 12px;
}

.toast-notification .toast-content {
    flex: 1;
}

.toast-notification .toast-title {
    font-weight: bold;
    color: #333;
}

.toast-notification .toast-details {
    font-size: 14px;
    color: #666;
    margin-top: 4px;
}

.toast-notification .toast-time {
    font-size: 12px;
    color: #999;
    margin-top: 4px;
}

.toast-notification .toast-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #999;
    padding: 0 5px;
}

.toast-notification.fade-out {
    animation: fadeOut 0.3s ease forwards;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateX(50px);
    }
}

.user-notification-item {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.notification-badge.pulse {
    animation: pulse 1s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}
*/
