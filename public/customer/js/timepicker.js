/**
 * Time Picker functionality
 */
function initializeTimePicker() {
    // Time picker variables
    let hour = 12;
    let minute = 0;
    let second = 0;
    let ampm = "PM";
    let endHour = 5;
    let endMinute = 0;
    let endSecond = 0;
    let endAmpm = "AM";
    let isSelectingStartTime = true; // Flag to track whether selecting start or end time
    
    // Initialize time display
    updateTimePickerDisplay();
    
    // Toggle between start and end time selection
    $('#start-time-label').click(function() {
        isSelectingStartTime = true;
        $('#start-time-label').addClass('active');
        $('#end-time-label').removeClass('active');
        
        // Show current start time values
        hour = hour;
        minute = minute;
        second = second;
        ampm = ampm;
        updateTimePickerDisplay();
    });
    
    $('#end-time-label').click(function() {
        isSelectingStartTime = false;
        $('#end-time-label').addClass('active');
        $('#start-time-label').removeClass('active');
        
        // Show current end time values
        hour = endHour;
        minute = endMinute;
        second = endSecond;
        ampm = endAmpm;
        updateTimePickerDisplay();
    });
    
    // Hour controls
    $('#hour-up').click(function() {
        hour = (hour % 12) + 1; // 1-12 range
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    $('#hour-down').click(function() {
        hour = (hour === 1) ? 12 : hour - 1; // 1-12 range
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    // Minute controls
    $('#minute-up').click(function() {
        minute = (minute + 1) % 60;
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    $('#minute-down').click(function() {
        minute = (minute === 0) ? 59 : minute - 1;
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    // Second controls
    $('#second-up').click(function() {
        second = (second + 1) % 60;
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    $('#second-down').click(function() {
        second = (second === 0) ? 59 : second - 1;
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    // AM/PM controls
    $('#ampm-up, #ampm-down').click(function() {
        ampm = (ampm === "AM") ? "PM" : "AM";
        updateTimePickerDisplay();
        updateCurrentTimeValues();
    });
    
    // Update the current time values based on which mode we're in
    function updateCurrentTimeValues() {
        if (isSelectingStartTime) {
            // Update start time
            hour = hour;
            minute = minute;
            second = second;
            ampm = ampm;
        } else {
            // Update end time
            endHour = hour;
            endMinute = minute;
            endSecond = second;
            endAmpm = ampm;
        }
    }
    
    // Update time picker display
    function updateTimePickerDisplay() {
        $('#hour-value').text(hour.toString().padStart(2, '0'));
        $('#minute-value').text(minute.toString().padStart(2, '0'));
        $('#second-value').text(second.toString().padStart(2, '0'));
        $('#ampm-value').text(ampm);
        
        // Update the time display
        $('#time-display').text(`${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}:${second.toString().padStart(2, '0')} ${ampm}`);
    }
    
    // Cancel button
    $('#time-cancel').click(function() {
        $('#time-picker-overlay').hide();
    });
    
    // Done button
    $('#time-done').click(function() {
        if (selectedDate && selectedDateCard) {
            // Format the selected time
            const startFormattedTime = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}${ampm}`;
            const endFormattedTime = `${endHour.toString().padStart(2, '0')}:${endMinute.toString().padStart(2, '0')}${endAmpm}`;
            
            // Create time range or single time based on whether it's available or scheduled
            let timeToDisplay;
            let newStatus;
            
            // If it's currently available, change to scheduled with single time
            if (!statusData[selectedDate] || statusData[selectedDate].status === 'Available') {
                newStatus = 'Video Call Scheduled';
                timeToDisplay = startFormattedTime; // Just show start time for scheduled
            } else {
                // If already scheduled, keep as scheduled
                newStatus = 'Video Call Scheduled'; 
                timeToDisplay = startFormattedTime;
            }
            
            // Update the status data
            if (!statusData[selectedDate]) {
                statusData[selectedDate] = { status: newStatus, time: timeToDisplay };
            } else {
                statusData[selectedDate].status = newStatus;
                statusData[selectedDate].time = timeToDisplay;
            }
            
            // Remove old status container
            selectedDateCard.find('.status-container').remove();
            
            // Add new status and time elements with updated styling
            const statusClass = newStatus.includes('Available') ? 'available' : 'scheduled';
            selectedDateCard.append(`
                <div class="status-container">
                    <div class="date-status ${statusClass}">${statusData[selectedDate].status}</div>
                    <div class="date-time">${statusData[selectedDate].time}</div>
                </div>
            `);
            
            // Display selected info
            $('#selected-date-info').text(`Selected: ${selectedDate} at ${timeToDisplay}`);
            $('#selected-date-info').show();
        }
        
        // Hide time picker
        $('#time-picker-overlay').hide();
    });
}