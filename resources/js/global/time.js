// Time Picker JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeTimePicker();
});

function initializeTimePicker() {
    const timePickerInput = document.querySelector('.time-picker-input');
    const timePickerDropdown = document.querySelector('.time-picker-dropdown');
    const closeBtn = document.querySelector('.time-picker-close');
    const nowBtn = document.querySelector('.time-picker-now');
    const clearBtn = document.querySelector('.time-picker-clear');
    const hourOptions = document.querySelectorAll('.hours-options .time-picker-option');
    const minuteOptions = document.querySelectorAll('.minutes-options .time-picker-option');

    let selectedHour = '';
    let selectedMinute = '';

    // Initialize with current value if exists
    if (timePickerInput && timePickerInput.value) {
        const timeParts = timePickerInput.value.split(':');
        if (timeParts.length === 2) {
            selectedHour = timeParts[0];
            selectedMinute = timeParts[1];
            updateSelectedOptions();
        }
    }

    // Toggle dropdown on input click
    if (timePickerInput) {
        timePickerInput.addEventListener('click', function(e) {
            e.preventDefault();
            toggleDropdown();
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (timePickerInput && timePickerDropdown && 
            !timePickerInput.contains(e.target) && 
            !timePickerDropdown.contains(e.target)) {
            closeDropdown();
        }
    });

    // Close button
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            closeDropdown();
        });
    }

    // Now button
    if (nowBtn) {
        nowBtn.addEventListener('click', function() {
            const now = new Date();
            selectedHour = now.getHours().toString().padStart(2, '0');
            selectedMinute = now.getMinutes().toString().padStart(2, '0');
            updateSelectedOptions();
            updateInputValue();
            closeDropdown();
        });
    }

    // Clear button
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            selectedHour = '';
            selectedMinute = '';
            timePickerInput.value = '';
            updateSelectedOptions();
            closeDropdown();
        });
    }

    // Hour selection

    hourOptions.forEach(option => {
        option.addEventListener('click', function() {
            selectedHour = this.getAttribute('data-value');
            updateSelectedOptions();
            updateInputValue();
        });
    });

    // Minute selection
    minuteOptions.forEach(option => {
        option.addEventListener('click', function() {
            selectedMinute = this.getAttribute('data-value');
            updateSelectedOptions();
            updateInputValue();
        });
    });

    function toggleDropdown() {
        if (timePickerDropdown.style.display === 'none' || !timePickerDropdown.style.display) {
            timePickerDropdown.style.display = 'block';
            timePickerInput.focus();
        } else {
            closeDropdown();
        }
    }

    function closeDropdown() {
        timePickerDropdown.style.display = 'none';
    }

    function updateSelectedOptions() {
        // Update hour selection
        hourOptions.forEach(option => {
            option.classList.remove('selected');
            if (option.getAttribute('data-value') === selectedHour) {
                option.classList.add('selected');
            }
        });

        // Update minute selection
        minuteOptions.forEach(option => {
            option.classList.remove('selected');
            if (option.getAttribute('data-value') === selectedMinute) {
                option.classList.add('selected');
            }
        });
    }

    function updateInputValue() {
        if (selectedHour && selectedMinute) {
            timePickerInput.value = `${selectedHour}:${selectedMinute}`;
        } else {
            timePickerInput.value = '';
        }
    }

    // Keyboard navigation
    if (timePickerInput) {
        timePickerInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown();
            }
        });
    }
}
