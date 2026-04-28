 
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
 <style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fefefe;
    margin: 2% auto;
    padding: 0;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    width: 90%;
    max-width: 1100px;
    position: relative;
    animation: modalFadeIn 0.3s;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 15px 20px;
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    border-radius: 10px 10px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}



.close-modal {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close-modal:hover,
.close-modal:focus {
    color: #007bff;
    text-decoration: none;
}

.modal-body {
    padding: 20px;
    max-height: 70vh;
    overflow-y: auto;
}

.modal-footer {
    padding: 15px 20px;
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
    border-radius: 0 0 10px 10px;
    text-align: right;
}

.confirm-booking-btn {
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.confirm-booking-btn:hover {
    background-color: #0069d9;
}

/* Calendar Styles */
.calendar-container {
    max-width: 900px;
    margin: 0 auto;
}

.month-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.month-title {
    font-size: 24px;
    font-weight: bold;
}
 

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
}

.weekday-header {
    text-align: center;
    font-weight: bold;
    padding: 10px 0;
    background-color: #e9ecef;
    border-radius: 5px;
}

.date-card {
    background-color: #e6f1ff;
    border-radius: 8px;
    padding: 10px;
    min-height: 120px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    cursor: pointer;
    overflow: hidden;
    margin-bottom: 10px;
}

.date-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.date-card.selected {
    background-color: #cce5ff;
    border: 2px solid #007bff;
}

.date-card.other-month {
    color: #6c757d;
}

.date-number {
    position: absolute;
    top: 10px;
    left: 10px;
    font-weight: bold;
    font-size: 18px;
}

.date-status {
    margin-top: 40px;
    text-align: center;
    font-size: 10px;
    font-weight: bold;
}

.date-time {
    margin-top: 5px;
    text-align: center;
    font-size: 14px;
    padding: 5px 0;
}

.available {
    color: #28a745;
}

.scheduled {
    color: #dc3545;
}

.status-container {
    margin-left: -10px;
    margin-right: -10px;
    margin-bottom: -10px;
    width: calc(100% + 20px);
    border-radius: 5px;
    box-shadow: 0px 1px 4px 0px hsla(0, 0%, 0%, 0.25);
    position: absolute;
    bottom: 0;
    left: 0;
    padding: 8px 0;
}

.selected-date-display {
    margin-top: 20px;
    padding: 15px;
    background-color: #cce5ff;
    border-radius: 8px;
    font-size: 18px;
    text-align: center;
    display: none;
}

/* Time Picker Styles */
.time-picker-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1100;
    display: none;
}

.time-picker-container {
    background-color: #f8f9fa;
    border-radius: 10px;
    width: 90%;
    max-width: 400px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    position: relative;
    top: 0;
    left: 0;
    transform: none;
    margin: 0 auto;
}

.time-picker-header {
    font-size: 20px;
    color: #6c757d;
    margin-bottom: 20px;
}

.mode-selector {
    display: flex;
    justify-content: center;
    margin-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 5px;
}

.mode-label {
    padding: 8px 15px;
    cursor: pointer;
    margin: 0 5px;
    border-radius: 4px;
    color: #6c757d;
}

.mode-label.active {
    background-color: #4ecdc4;
    color: white;
}

.time-display {
    background-color: white;
    border: 1px solid #ced4da;
    border-radius: 5px;
    padding: 15px;
    text-align: center;
    font-size: 18px;
    margin-bottom: 20px;
}

.time-selector {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    margin-bottom: 20px;
    font-size: 24px;
}

.time-unit {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 60px;
}

.time-value {
    font-size: 14px;
    font-weight: bold;
}

.time-separator {
    font-size: 32px;
    font-weight: bold;
    margin: 0 5px;
}

.time-control {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    font-size: 18px;
    user-select: none;
}

.time-control:hover {
    background-color: #e9ecef;
}

.time-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.time-button-cancel {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
    color: #6c757d;
    border-radius: 5px;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    flex: 1;
    margin-right: 10px;
}

.time-button-done {
    background-color: #4ecdc4;
    border: none;
    color: white;
    border-radius: 5px;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    flex: 2;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .calendar-grid {
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .date-card {
        min-height: 80px;
        padding: 5px;
        margin-bottom: 5px;
    }

    .date-number {
        font-size: 14px;
    }

    .date-status,
    .date-time {
        font-size: 12px;
    }

    .status-container {
        padding: 5px 0;
    }

    .month-title {
        font-size: 18px;
    }

    .nav-buttons button {
        padding: 5px 10px;
        font-size: 14px;
    }

    .modal-content {
        width: 95%;
        margin: 5% auto;
    }



    .time-picker-container {
        width: 95%;
        max-width: 350px;
        padding: 15px;
    }
}

@media (max-width: 480px) {
    body {
        margin: 10px;
    }

    .calendar-grid {
        grid-template-columns: repeat(7, 1fr);
        gap: 3px;
    }

    .weekday-header {
        padding: 5px 0;
        font-size: 12px;
    }

    .date-card {
        min-height: 60px;
    }

    .date-status {
        margin-top: 20px;
        font-size: 10px;
    }

    .date-time {
        font-size: 9px;
    }

    .modal-content {
        width: 98%;
        margin: 2% auto;
    }

    .modal-body {
        padding: 10px;
    }

    .set-availability-btn {
        font-size: 14px;
        padding: 10px 15px;
    }

    .set-availability-btn img {
        width: 20px;
        height: 20px;
    }

    .time-picker-container {
        width: 95%;
        max-width: 320px;
        padding: 10px;
    }

    .time-selector {
        gap: 2px;
    }

    .time-value {
        font-size: 24px;
    }

    .time-control {
        width: 30px;
        height: 30px;
    }
}
</style>
<!-- Calendar Modal -->
<div id="calendarModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h5 style="  margin-left: 20%;">Pick a date and time to schedule video call with consultant</h5>
            <span class="close-modal">&times;</span>
        </div>
        <div class="modal-body p-4">
            <div class="calendar-container">
                <div class="month-header">
                    <div class="nav-buttons">
                        <button id="prev-month" clss="time-button-done">Previous</button>
                    </div>
                    <div class="month-title" id="month-year">March 2025</div>
                    <div class="nav-buttons">
                        <button id="next-month" class="time-button-done">Next</button>
                    </div>
                </div>

                <div class="calendar-grid" id="weekday-headers">
                    <div class="weekday-header">Sun</div>
                    <div class="weekday-header">Mon</div>
                    <div class="weekday-header">Tue</div>
                    <div class="weekday-header">Wed</div>
                    <div class="weekday-header">Thu</div>
                    <div class="weekday-header">Fri</div>
                    <div class="weekday-header">Sat</div>
                </div>

                <div class="calendar-grid" id="calendar-days">
                    <!-- Calendar days will be generated here -->
                </div>

            </div>
        </div>
        <div class="modal-footer ">
    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
    <button id="confirmBookingBtn" class="btn btn-info text-white">Done</button>
</div>
    </div>
</div>
<!-- Time Picker Dialog -->
<div class="time-picker-overlay" id="time-picker-overlay">
    <div class="time-picker-container">
        <div class="time-picker-header">Select time:</div>


        <div class="time-display" id="time-display">Time</div>

        <div class="time-selector">
            <!-- Hour -->
            <div class="time-unit">
                <div class="time-control" id="hour-up">▲</div>
                <div class="time-value" id="hour-value">12</div>
                <div class="time-control" id="hour-down">▼</div>
            </div>

            <div class="time-separator">:</div>

            <!-- Minute -->
            <div class="time-unit">
                <div class="time-control" id="minute-up">▲</div>
                <div class="time-value" id="minute-value">00</div>
                <div class="time-control" id="minute-down">▼</div>
            </div>

            <div class="time-separator">:</div>

            <!-- Second -->
            <div class="time-unit">
                <div class="time-control" id="second-up">▲</div>
                <div class="time-value" id="second-value">00</div>
                <div class="time-control" id="second-down">▼</div>
            </div>

            <div class="time-separator" style="margin-left: 10px;">-</div>

            <!-- AM/PM -->
            <div class="time-unit">
                <div class="time-control" id="ampm-up">▲</div>
                <div class="time-value" id="ampm-value">PM</div>
                <div class="time-control" id="ampm-down">▼</div>
            </div>
        </div>

        <div class="time-buttons">
            <button class="time-button-cancel" id="time-cancel">Cancel</button>
            <button class="time-button-done" id="time-done">Done</button>
        </div>
    </div>
</div>
