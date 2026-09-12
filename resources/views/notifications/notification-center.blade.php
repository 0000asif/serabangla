<div class="notification-center">
  <div class="notification-header">
    <h5>Live Notifications</h5>
    <button class="btn btn-sm btn-link" onclick="markAllRead()">Mark all read</button>
  </div>
  <div id="notification-list" class="notification-list">
    <!-- Notifications will appear here -->
  </div>
</div>

<script>
  // Listen for admin notifications
  window.Echo.channel('admin-notifications')
    .listen('.admin.notification', (event) => {
      addNotification(event);
    });

  function addNotification(event) {
    const list = document.getElementById('notification-list');
    const notification = document.createElement('div');
    notification.className = `notification-item notification-${event.type}`;
    notification.innerHTML = `
            <div class="notification-icon">${event.icon}</div>
            <div class="notification-content">
                <div class="notification-message">${event.message}</div>
                <small class="notification-time">${event.timestamp}</small>
            </div>
            <button class="notification-close" onclick="this.parentElement.remove()">×</button>
        `;

    list.prepend(notification);
    updateNotificationBadge();
  }

  function updateNotificationBadge() {
    const count = document.querySelectorAll('.notification-item').length;
    const badge = document.getElementById('notification-badge');
    if (badge) {
      badge.textContent = count;
      badge.style.display = count > 0 ? 'block' : 'none';
    }
  }

  function markAllRead() {
    document.getElementById('notification-list').innerHTML = '';
    updateNotificationBadge();
  }
</script>