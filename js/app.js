
// ========================================
// 1. Toggle All Passwords
// ========================================

function toggleAllPassword() {
    if(event) {
        event.preventDefault();
    }
    const $inputs = $('.password_input');
    const $btns = $('#allToggleBtn');

    const isHiddens = $inputs.prop('type') === 'password';

    $inputs.prop('type', isHiddens ? 'text' : 'password');

    $btns.text(
        isHiddens ? "Hide All Passwords" : "Show All Passwords"
    );
}


// ========================================
// 2. Toggle Individual Password
// ========================================

$(document).on('click', '.toggleBtn', function(e){
    e.preventDefault();

    const $Input = $($(this).data('target'));  
    const isHidden = $Input.attr('type') === 'password';

    $Input.attr('type', isHidden ? 'text' : 'password');

    $(this).find('#eyeIcon').attr('src',
        isHidden ? "/images/toggle_password.png" 
        : "/images/toggle_password_off.png"
    )


});

// ========================================
// 3. Evaluate Password Strength
// ========================================
function evalPasswordStrength() {
    const strength = document.getElementById('password').value;
    const progress_bar = document.getElementById('percentage_password');
    const message = document.getElementById('message_password');

    let percentages = 0;

    if (strength.length >= 8 && strength.length <= 20) {
        percentages += 20;
    }

    if (/[!@#$%^&*()_+]/.test(strength)) {
        percentages += 20;
    }

    if (/[A-Z]/.test(strength)) {
        percentages += 20;
    }

    if (/[a-z]/.test(strength)) {
        percentages += 20;
    }

    if (/[0-9]/.test(strength)) {
        percentages += 20;
    }

    progress_bar.style.width = percentages + '%';

    if (percentages === 100) {
        progress_bar.style.background = 'green';
        message.style.color = 'green';
        message.textContent = 'The password is strong.';
    }
    else if (percentages >= 80) {
        progress_bar.style.background = 'lightgreen';
        message.style.color = 'lightgreen';
        message.textContent = 'The password is moderate.';
    }
    else if (percentages >= 60) {
        progress_bar.style.background = 'orange';
        message.style.color = 'orange';
        message.textContent = 'The password is weak.';
    }
    else if (percentages >= 20) {
        progress_bar.style.background = 'red';
        message.style.color = 'red';
        message.textContent = 'The password is very weak.';
    }
    else {
        progress_bar.style.background = 'white';
        message.style.color = 'black';
        message.textContent = '-';
    }

    const condition = {
        length: strength.length >= 8 && strength.length <= 20,
        uppercase: /[A-Z]/.test(strength),
        lowercase: /[a-z]/.test(strength),
        number: /[0-9]/.test(strength),
        special: /[!@#$%^&*()_+]/.test(strength)
    }

    document.querySelectorAll('#Condition_password li').forEach(function(li){
    li.classList.toggle('valid', condition[li.dataset.rule]);
});

}

// ========================================
// 4. Profile Photo Live Preview
// ========================================

document.addEventListener('DOMContentLoaded', function () {

    const photoInput = document.querySelector(
        'input[name="profile_photo"]'
    );

    const profilePreview = document.getElementById('profilePreview');

    if (photoInput && profilePreview) {

        photoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {

                // Check whether the selected file is an image
                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    this.value = '';
                    return;
                }

                // Preview the selected image immediately
                const imageURL = URL.createObjectURL(file);

                profilePreview.src = imageURL;
            }

        });

    }

});



document.addEventListener('DOMContentLoaded', function () {

    const photo_Input = document.querySelector(
        'input[name="image"]'
    );

    const profilePreview = document.getElementById('profile_Preview');

    if (photo_Input && profilePreview) {

        photo_Input.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {

                // Check whether the selected file is an image
                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    this.value = '';
                    return;
                }

                // Preview the selected image immediately
                const imageURL = URL.createObjectURL(file);

                profilePreview.src = imageURL;
            }

        });

    }

});

// ========================================
// 5. Delete confirm 
// ========================================

$('[data-confirm]').on('click', e =>{
    const text = e.target.dataset.confirm || 'Are you sure?';
    if(!confirm(text)){
        e.preventDefault();
        e.stopImmediatePropagation();
    }

});
// ========================================
// 6. Clear Search Input
// ========================================

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchInput');
    const clearButton = document.getElementById('clearSearch');

    if (searchInput && clearButton) {

        function updateClearButton() {
            clearButton.style.display = searchInput.value.length > 0
                ? 'block'
                : 'none';
        }

        clearButton.addEventListener('click', function () {
            searchInput.value = '';
            updateClearButton();
            searchInput.focus();
        });

        searchInput.addEventListener('input', updateClearButton);

        updateClearButton();
    }

});


// ==============================
// AI Chatbot
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    // Only run on AI Chatbot page
    if (
        !window.chatConfig ||
        !document.getElementById('chatForm')
    ) {
        return;
    }

    // 1. Conversation Configuration
    let conversationId = window.chatConfig.conversationId;

    // 2. DOM Elements
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const messages = document.getElementById('messages');
    const errorMessage = document.getElementById('errorMessage');
    const sendBtn = document.getElementById('sendBtn');

    const historyModal = document.getElementById('historyModal');

    // 3. Display Chat Message
    function addMessage(content, sender) {

        const messageDiv = document.createElement('div');
        messageDiv.className = 'ai-message ' + sender;

        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';

        if (sender === 'ai') {
            contentDiv.innerHTML = DOMPurify.sanitize(
                marked.parse(content)
            );
        } else {
            contentDiv.textContent = content;
        }

        messageDiv.appendChild(contentDiv);
        messages.appendChild(messageDiv);

        scrollToBottom();
    }

    // 4. Auto Scroll
    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    // 5. Send Message
    chatForm.addEventListener('submit', async (e) => {

        e.preventDefault();

        const message = messageInput.value.trim();

        if (!message) return;

        errorMessage.textContent = '';

        addMessage(message, 'member');

        messageInput.value = '';

        sendBtn.disabled = true;
        sendBtn.textContent = 'Sending...';

        try {

            const response = await fetch('../../api/chat.php', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    message: message,
                    conversation_id: conversationId
                })

            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.error || 'Unable to get AI response.');
            }

            conversationId = data.conversation_id;

            addMessage(data.reply, 'ai');

        } catch (error) {

            errorMessage.textContent = error.message;

        } finally {

            sendBtn.disabled = false;
            sendBtn.textContent = 'Send';

            messageInput.focus();

        }

    });

    // 6. Start New Conversation
    document.getElementById('newChatBtn').addEventListener('click', () => {

        conversationId = '';

        messages.innerHTML = `
            <div class="ai-welcome">
                <h2>Hello! Welcome to Story Vault AI</h2>
                <p>Ask me anything about books or reading.</p>
            </div>
        `;

        messageInput.value = '';
        errorMessage.textContent = '';

        messageInput.focus();

    });

    // 7. Chat History Modal
    document.getElementById('historyBtn').addEventListener('click', () => {
        historyModal.style.display = 'flex';
    });

    document.getElementById('closeHistoryBtn').addEventListener('click', () => {
        historyModal.style.display = 'none';
    });

    historyModal.addEventListener('click', (e) => {

        if (e.target === historyModal) {
            historyModal.style.display = 'none';
        }

    });

    // 8. Initial Scroll
    scrollToBottom();

});


// ==============================
// 9. Borrowing Report Chart
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('borrowingChart');

    // Only run on Report Management page
    if (ctx && typeof Chart !== 'undefined') {
        let chartLabel = '';
        let yAxisLabel = '';

        if (window.reportType === 'borrowing') {
            chartLabel = 'Total Borrowings';
            yAxisLabel = 'Number of Borrowings';

        } else if (window.reportType === 'book') {
            chartLabel = 'Book Quantity';
            yAxisLabel = 'Quantity';

        } else if (window.reportType === 'member') {
            chartLabel = 'New Members';
            yAxisLabel = 'Number of Members';
            xAxisLabel = 'Month';

        } else if (window.reportType === 'fine') {
            chartLabel = 'Fine Amount';
            yAxisLabel = 'Amount (RM)';

        } else if (window.reportType === 'reservation') {
            chartLabel = 'Total Reservations';
            yAxisLabel = 'Number of Reservations';
        }

        const existingChart = Chart.getChart(ctx);

        if (existingChart) {
            existingChart.destroy();
        }

        const chartType = window.reportType === 'member' ? 'line' : 'bar';

        new Chart(ctx, {
            

            type: chartType,

            data: {
                labels: window.chartLabels,

                datasets: [{
                    label:chartLabel,
                    data: window.chartValues,

                    backgroundColor: window.reportType === 'member'
                        ? 'rgba(139, 92, 246, 0.15)'
                        : '#8b5cf6',

                    borderColor: '#7c3aed',

                    borderWidth: window.reportType === 'member' ? 2 : 1,

                    borderRadius: window.reportType === 'member' ? 0 : 8,

                    tension: window.reportType === 'member' ? 0.35 : 0,

                    fill: window.reportType === 'member',

                    pointRadius: window.reportType === 'member' ? 4 : 0,

                    pointBackgroundColor: '#7c3aed'
}]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        title: {
                            display: true,
                            text:yAxisLabel
                        }
                    },

                    x: {
                        title: {
                            display: true,
                            text: 'Period'
                        }
                    }
                }
            }

        });

    }

});


// ==============================
// 10. Member Status Pie Chart
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('memberStatusChart');

    console.log('Pie Chart Canvas:', ctx);
    console.log('Member Labels:', window.memberStatusLabels);
    console.log('Member Values:', window.memberStatusValues);

    if (ctx && typeof Chart !== 'undefined') {

        new Chart(ctx, {

            type: 'pie',

            data: {
                labels: window.memberStatusLabels,

                datasets: [{
                    label: 'Members',

                    data: window.memberStatusValues,

                    backgroundColor: [
                        '#8b5cf6',
                        '#EF4444',
                        '#f59e0b'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true,
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {

                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + value, 0
                                );

                                const value = context.raw;

                                const percentage = total > 0
                                    ? (value / total * 100).toFixed(1)
                                    : 0;

                                return context.label + ': ' +
                                    value + ' (' + percentage + '%)';
                            }
                        }
                    }

                }

            }

        });

    }

});

// ========================================
// 11. Reservation Status Pie Chart
// ========================================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('reservationStatusChart');

    if (ctx && typeof Chart !== 'undefined') {

        new Chart(ctx, {

            type: 'pie',

            data: {
                labels: reservationStatusLabels,

                datasets: [{

                    label: 'Reservations',

                    data: reservationStatusValues,

                    backgroundColor: [
                        '#f59e0b',
                        '#8b5cf6',
                        '#10b981'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 2

                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true,
                        position: 'bottom'
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + value, 0
                                );

                                const value = context.raw;

                                const percentage = total > 0
                                    ? (value / total * 100).toFixed(1)
                                    : 0;

                                return context.label + ': ' +
                                    value + ' (' + percentage + '%)';
                            }

                        }

                    }

                }

            }

        });

    }

});

// ==============================
// Most Borrowed Book Categories Pie Chart
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('mostBorrowedCategoriesChart');

    if (ctx && typeof Chart !== 'undefined') {

        new Chart(ctx, {
            type: 'pie',

            data: {
                labels: window.categoryLabels,

                datasets: [{
                    label: 'Total Borrowings',
                    data: window.categoryValues,

                    backgroundColor: [
                        '#8B5CF6', // Purple
                        '#10B981', // Green
                        '#F59E0B', // Orange
                        '#EC4899', // Pink
                        '#3B82F6', // Blue
                        '#EF4444', // Red
                        '#14B8A6'  // Teal
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                animation:{
                    duration:0
                },

                
            plugins: {

                legend: {
                    display: true,
                    position: 'bottom',

                    labels: {
                        boxWidth: 40,
                        boxHeight: 12,
                        padding: 20,
                        color: '#888888',
                        usePointStyle: false
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {

                            const total = context.dataset.data.reduce(
                                (sum, value) => sum + value, 0
                            );

                            const value = context.raw;

                            const percentage = total > 0
                                ? (value / total * 100).toFixed(1)
                                : 0;

                            return context.label + ': ' +
                                value + ' books (' +
                                percentage + '%)';
                        }
                    }
                }

            }

            }
        });
    }
});

// ========================================
// Book Quantity by Category Pie Chart
// ========================================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('bookCategoryPieChart');
    console.log('Inventory Category Labels:', window.inventoryCategoryLabels);
    console.log('Inventory Category Values:', window.inventoryCategoryValues);

    if (ctx && typeof Chart !== 'undefined') {

        new Chart(ctx, {

            type: 'pie',

            data: {

                labels: window.inventoryCategoryLabels,

                datasets: [{

                    label: 'Book Quantity',

                    data: window.inventoryCategoryValues,

                    backgroundColor: [
                        '#4F46E5', // Blue
                        '#F97316', // Orange
                        '#EF4444', // Red
                        '#5DB39A', // Green
                        '#8B5CF6', // Purple
                        '#F59E0B', // Yellow
                        '#06B6D4'  // Cyan
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 2

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true,
                        position: 'bottom',
                        labels:{
                            padding:15,
                            boxWidth:40,
                            boxHeight:15
                        }
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + value, 0
                                );

                                const value = context.raw;

                                const percentage = total > 0
                                    ? (value / total * 100).toFixed(1)
                                    : 0;

                                return context.label + ': ' +
                                    value + ' books (' +
                                    percentage + '%)';
                            }

                        }

                    }

                }

            }

        });

    }

});


// ==============================
// Fine Payment Status Pie Chart
// ==============================

document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('finePaymentPieChart');

    if (ctx && typeof Chart !== 'undefined') {

        new Chart(ctx, {
            type: 'pie',

            data: {
                labels: window.pieLabels,

                datasets: [{
                    label: 'Fine Amount (RM)',
                    data: window.pieValues,

                    backgroundColor: [
                        '#10B981',
                        '#EF4444'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {

                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + value, 0
                                );

                                const value = context.raw;

                                const percentage = total > 0
                                    ? (value / total * 100).toFixed(1)
                                    : 0;

                                return context.label + ': RM ' +
                                    value.toFixed(2) + ' (' +
                                    percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
});


// ==========================================
// Export Report to PDF
// ==========================================

document.addEventListener('DOMContentLoaded', function () {

    const exportBtn = document.getElementById('exportPdfBtn');

    if (exportBtn) {

        exportBtn.addEventListener('click', function () {


            const report = document.getElementById('reportToExport');

            if (!report) {
                alert('Report content not found.');
                return;
            }

            const options = {
                margin: 8,

                filename: 'Library_Report.pdf',

                image: {
                    type: 'jpeg',
                    quality: 0.98
                },

                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    windowWidth: 1400
                },

                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'
                },

                pagebreak: {
                    mode: ['css', 'legacy']
                }
            };

            
        html2pdf()
            .set(options)
            .from(report)
            .outputPdf('blob')
            .then(async function (pdfBlob) {

                try {
                    const fileHandle = await window.showSaveFilePicker({
                        suggestedName: 'Library_Report.pdf',
                        types: [{
                            description: 'PDF Files',
                            accept: {
                                'application/pdf': ['.pdf']
                            }
                        }]
                    });

                    const writable = await fileHandle.createWritable();

                    await writable.write(pdfBlob);
                    await writable.close();

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('PDF Export Error:', error);
                    alert('Unable to export PDF.');

                }

            });

                });
            }
});


