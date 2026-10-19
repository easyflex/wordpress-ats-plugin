<?php
    $fields        = get_query_var('ats_vacancies_overview_display_fields');
    $sortingValue  = filter_input(INPUT_GET, 'sort_by', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $preventForm   = get_query_var('ats_vacancy_overview_prevent_form_in_filtering', false); // for use in admin menu -> designer
    if (!empty($fields)) {
?>
<?php if ($preventForm) { ?>
    <div class="ats_filtering">
<?php } else { ?>
    <form class="ats_filtering" itemprop="potentialAction" itemscope itemtype="https://schema.org/SearchAction" action="<?php echo get_page_link(); ?>">
<?php } ?>
    <?php foreach ($fields as $field){
        ?>
        <div class="ats_filtering__single">
            <?php if (!empty($field['label'])) { ?>
                <label for="<?php echo $field['name'];?>_filter" class="ats_input__label">
                    <?php echo $field['label']; ?>
                </label>
            <?php } if ($field['type'] === 'select') {?>
                <select class="ats_input__control--small" name="<?php echo $field['name'];?>" id="<?php echo $field['name'];?>">
                    <option></option>
                    <?php foreach($field['options'] as $option){ ?>
                        <option value="<?php echo $option['value'];?>" <?php if($field['value'] === $option['value']){echo 'selected';} ?>><?php echo $option['label'];?></option>
                    <?php } ?>
                </select>
            <?php } else {?>
                <input
                    id="<?php echo $field['name'];?>_filter"
                    value="<?php echo $field['value']; ?>"
                    type="<?php echo $field['type']; ?>"
                    name="<?php echo $field['name'];?>"
                    class="ats_input__control--small"
                >
            <?php } ?>
        </div>
    <?php } ?>
    <div class="ats_filtering__single">
        <label for="ats_sort_by" class="ats_input__label">
            <?php echo get_query_var('ats_sort_text'); ?>
        </label>
        <select name="sort_by" id="ats_sort_by" class="ats_input__control--small">
            <option></option>
            <?php foreach ($fields as $field){
                if (empty($field['wp_field'])) {
                    continue;
                }
                ?>
                <option value="<?php echo $field['wp_field'];?>" <?php if ($sortingValue === $field['wp_field']) {?> selected="selected" <?php }?>>
                    <?php echo $field['label'];?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="ats_filtering__single--action">
        <input type="submit" class="ats_button__small" value="Filter">
    </div>
<?php if ($preventForm) { ?>
    </div>
<?php } else { ?>
    </form>
<?php }
    } ?>