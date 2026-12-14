<?php
$categories = \App\Libraries\ParticipationBooking::categories($booking_type);
$chapters = \App\Libraries\ParticipationBookingSettings::chapters();
$value = static function ($key) use ($booking_record) {
    $posted = service('request')->getPost($key);
    return is_scalar($posted) ? (string) $posted : (string) ($booking_record[$key] ?? '');
};
?>
<h5 class="mt-3">Booking settings</h5>
<?php if (!empty($booking_error)): ?>
    <div class="alert alert-danger"><?= esc($booking_error) ?></div>
<?php endif; ?>
<div class="row">
    <div class="col-md-3 form-group">
        <label for="seats_total">Seat limit</label>
        <input class="form-control" id="seats_total" name="seats_total" type="number" min="1" max="1000000" value="<?= esc($value('seats_total')) ?>">
        <small>Leave blank for unlimited seats.</small>
    </div>
    <div class="col-md-5 form-group">
        <label for="rsvp_deadline">RSVP and cancellation deadline</label>
        <input class="form-control" id="rsvp_deadline" name="rsvp_deadline" type="datetime-local"
            value="<?= esc(str_replace(' ', 'T', substr($value('rsvp_deadline'), 0, 16))) ?>">
        <small>India time. Leave blank to close at the start time.</small>
    </div>
    <div class="col-md-4 form-group">
        <label for="chapter_id">Chapter</label>
        <select class="form-control" id="chapter_id" name="chapter_id">
            <option value="">All chapters</option>
            <?php foreach ($chapters as $chapter): ?>
                <option value="<?= (int) $chapter['id'] ?>" <?= $value('chapter_id') === (string) $chapter['id'] ? 'selected' : '' ?>>
                    <?= esc($chapter['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
        <div class="col-md-4 form-group">
            <label for="circle_id">Circle</label>
            <select class="form-control" id="circle_id" name="circle_id">
                <option value="">No circle restriction</option>
                <?php foreach (\App\Libraries\ParticipationBookingSettings::circles() as $circle): ?>
                    <option value="<?= (int) $circle['id'] ?>" data-chapter="<?= (int) $circle['chapter_id'] ?>" <?= $value('circle_id') === (string) $circle['id'] ? 'selected' : '' ?>>
                        <?= esc($circle['chapter_name'].' / '.$circle['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small>Choosing a circle limits access and alerts to that circle.</small>
        </div>
        <script>
            document.getElementById('circle_id').addEventListener('change', function () {
                const chapter = this.options[this.selectedIndex].dataset.chapter;
                if (chapter) {
                    const field = document.getElementById('chapter_id');
                    field.value = chapter;
                    if (window.jQuery) window.jQuery(field).trigger('change');
                }
            });
        </script>
    <div class="col-md-4 form-group">
        <label for="category">Category</label>
        <select class="form-control" id="category" name="category">
            <option value="">No category</option>
            <?php foreach ($categories as $key => $label): ?>
                <option value="<?= esc($key) ?>" <?= $value('category') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4 form-group">
        <label for="latitude">Venue latitude</label>
        <input class="form-control" id="latitude" name="latitude" type="number" step="any" min="-90" max="90" value="<?= esc($value('latitude')) ?>">
    </div>
    <div class="col-md-4 form-group">
        <label for="longitude">Venue longitude</label>
        <input class="form-control" id="longitude" name="longitude" type="number" step="any" min="-180" max="180" value="<?= esc($value('longitude')) ?>">
    </div>
    <div class="col-md-6 form-group">
        <label for="organizer_email">Public organizer email</label>
        <input class="form-control" id="organizer_email" name="organizer_email" type="email" maxlength="150" value="<?= esc($value('organizer_email')) ?>">
    </div>
    <div class="col-md-6 form-group">
        <label for="organizer_phone">Public organizer phone</label>
        <input class="form-control" id="organizer_phone" name="organizer_phone" type="tel" maxlength="40" value="<?= esc($value('organizer_phone')) ?>">
    </div>
    <div class="col-md-6 form-group">
        <label for="highlights">Highlights</label>
        <textarea class="form-control" id="highlights" name="highlights" maxlength="5000" rows="4" placeholder="One highlight per line"><?= esc($value('highlights')) ?></textarea>
    </div>
    <div class="col-md-6 form-group">
        <label for="agenda">Agenda</label>
        <textarea class="form-control" id="agenda" name="agenda" maxlength="5000" rows="4" placeholder="10:00 AM | Welcome and introductions"><?= esc($value('agenda')) ?></textarea>
        <small>One session per line. Separate the time and title with |.</small>
    </div>
    <?php if ($booking_type === 'workshop'): ?>
        <div class="col-12 form-group">
            <input type="hidden" name="is_live" value="0">
            <label><input type="checkbox" name="is_live" value="1" <?= $value('is_live') === '1' ? 'checked' : '' ?>> Live workshop</label>
        </div>
    <?php endif; ?>
</div>
