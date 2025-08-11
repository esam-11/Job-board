// ملف جافاسكريبت بسيط لتحديث المحادثة وإرسال الرسائل بشكل فوري عبر AJAX
// يجب تضمينه في صفحة messages/show.blade.php

document.addEventListener('DOMContentLoaded', function() {
    // تحديث الرسائل كل 5 ثواني
    setInterval(fetchMessages, 5000);

    function fetchMessages() {
        var conversationId = document.getElementById('conversationId').value;
        fetch('/api/messages/' + conversationId)
            .then(response => response.json())
            .then(data => {
                var messagesContainer = document.getElementById('messagesContainer');
                messagesContainer.innerHTML = '';
                data.forEach(function(message) {
                    var msgDiv = document.createElement('div');
                    msgDiv.className = 'mb-2';
                    msgDiv.innerHTML = `<strong>${message.sender_name}:</strong> ${message.message} <br><small>${message.created_at}</small>`;
                    messagesContainer.appendChild(msgDiv);
                });
            });
    }

    // إرسال رسالة عبر AJAX
    document.getElementById('sendMessageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = e.target;
        var formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            form.reset();
            fetchMessages();
        });
    });
});
