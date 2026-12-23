<?php
require_once __DIR__.'/includes/forms.php';
require_once __DIR__.'/includes/slots.php';
require __DIR__.'/header.php';
?>
<main>
    <?php hero($page); ?>
    <section class="container my-5 card_wrapper">
        <?php introduction($page); ?>
        <div class="row g-4">
            <div class="col-lg-7 col-xl-6">
                <form id="appointmentForm" method="POST" action="save_appointment.php" class="row appointment-form mx-auto">
                    <?php formFields('appointment'); ?>
                    <div class="col-md-6 mb-4">
                        <label for="appt-name">Full name</label>
                        <input id="appt-name" type="text" name="name" autocomplete="name" maxlength="100" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="appt-email">Email address</label>
                        <input id="appt-email" type="email" name="email" autocomplete="email" maxlength="100" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="appt-phone">Phone number</label>
                        <input id="appt-phone" type="tel" name="phone" autocomplete="tel" maxlength="20" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="appointment_date">Preferred date</label>
                        <input type="date" id="appointment_date" name="appointment_date" min="<?= clinicNow()->format('Y-m-d') ?>" class="form-control" required>
                    </div>
                    <div class="col-12 mb-4">
                        <label for="time_slot">Preferred time</label>
                        <select id="time_slot" name="time_slot" class="form-control" required aria-describedby="slot-note" disabled>
                            <option value="">Select a date first</option>
                        </select>
                        <p id="slot-note" role="status" aria-live="polite"></p>
                        <small><?= esc(CLINIC_HOURS) ?> All times are local to Vizianagaram.</small>
                    </div>
                    <div class="col-12 mb-4">
                        <label for="appt-message">Message (optional)</label>
                        <textarea id="appt-message" name="message" class="form-control" rows="4" maxlength="2000"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" disabled>Request appointment</button>
                </form>
            </div>
            <div class="col-lg-5 col-xl-6"><iframe title="Clinic location" src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d30334.605525010476!2d83.38071781801781!3d18.12583900511469!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d18.136257!2d83.3896213!4m5!1s0x3a3be551bb580c3f%3A0xa15d74cd17e1d939!2sD.%20NO.%2022-1-10%2C%20Ist%20Floor%2C%20Apple%20Dental%20Specialities%2C%20A.G%20Complex%2C%20Ananda%20Gajapathi%20Rd%2C%20Ambati%20Satram%20Area%2C%20Vizianagaram%2C%20Andhra%20Pradesh%20535002!3m2!1d18.115064399999998!2d83.4140839!5e0!3m2!1sen!2sin!4v1735639081429!5m2!1sen!2sin"
                    width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe></div>
        </div>
    </section>
    <?php questions($page); relatedReading($page); ?>
</main>
<script src="js/forms.js"></script>
<?php require __DIR__.'/footer.php'; ?>
