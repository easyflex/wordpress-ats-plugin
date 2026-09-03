<?php
    $vacancyId         = get_query_var('ats_vacancy_id');
    $postProcessUrl    = function() { echo Ats_Route_Service::get_post_process_url(); };
    $text              = get_query_var('ats_application_texts');
    $fields            = get_query_var('ats_application_fields');
    $forDesigner       = get_query_var('shortcode_for_designer', false);
    $uniqueId          = uniqid();
    $requiredField     = function (bool $isRequired = true, string $text = 'Dit veld is verplicht') {
        if ($isRequired) {
            echo "<small class=\"ats_tooltip\" data-title=\"{$text}\">*</small>";
        }
    };
    // Phone input: country selector defaults to the Netherlands, flags are shipped with the plugin (public/flags).
    $translations       = array_merge(['country_code' => 'Landcode', 'search_country' => 'Zoek land', 'locale' => 'nl'], (array) get_query_var('ats_application_translations', []));
    $defaultCountry     = 'NL';
    $defaultCountryCode = Ats_Phone_Helper::DEFAULT_COUNTRY_CODE;
    $flagsUrl           = plugin_dir_url(dirname(__DIR__)) . 'flags/';
?>
<div class="ats_vacancy_form">
    <?php if (!empty($text['ats_application_form_title'])){ ?>
        <h3>
            <?php echo $text['ats_application_form_title']; ?>
        </h3>
    <?php } ?>
    <?php if ($forDesigner) { ?>
        <div class="ats_vacancy_form__inner">
    <?php } else { ?>
        <form data-url="<?php $postProcessUrl(); ?>" method="post" class="ats_vacancy_form__inner">
    <?php } if (!empty($fields['ats_application_initials'])) { ?>
            <div class="ats_input">
                <label for="initials-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--initials-<?php echo $uniqueId; ?>">
                    <?php
                        echo $fields['ats_application_initials'];
                        if (!empty($fields['ats_application_initials_should_be_required'])) { $requiredField(); }
                    ?>
                </label>
                <input
                    type="text"
                    name="initials"
                    id="initials-<?php echo $uniqueId; ?>"
                    class="ats_input__control"
                    aria-label="<?php echo $fields['ats_application_initials']; ?>"
                    aria-describedby="ats_vacancy_form--initials-<?php echo $uniqueId; ?>"
                >
            </div>
        <?php } ?>
        <div class="ats_input">
            <label for="firstname-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--firstname-<?php echo $uniqueId; ?>"><?php echo $fields['ats_application_firstname']; $requiredField(); ?></label>
            <input type="text" name="firstname" id="firstname-<?php echo $uniqueId; ?>" class="ats_input__control" aria-label="<?php echo $fields['ats_application_firstname']; ?>" aria-describedby="ats_vacancy_form--firstname-<?php echo $uniqueId; ?>">
        </div>
        <?php if (!empty($fields['ats_application_insertion'])) { ?>
        <div class="ats_input">
            <label for="insertion-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--insertion-<?php echo $uniqueId; ?>">
                <?php
                    echo $fields['ats_application_insertion'];
                    $requiredField(!empty($fields['ats_application_insertion_should_be_required']));
                ?>
            </label>
            <input
                type="text"
                name="insertion"
                id="insertion-<?php echo $uniqueId; ?>"
                class="ats_input__control"
                aria-label="<?php echo $fields['ats_application_insertion']; ?>"
                aria-describedby="ats_vacancy_form--insertion-<?php echo $uniqueId; ?>"
            >
        </div>
        <?php } ?>
        <div class="ats_input">
            <label for="lastname-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--lastname-<?php echo $uniqueId; ?>"><?php echo $fields['ats_application_lastname']; ?> <?php $requiredField(); ?></label>
            <input type="text" name="lastname" id="lastname-<?php echo $uniqueId; ?>" class="ats_input__control" aria-label="<?php echo $fields['ats_application_lastname']; ?>" aria-describedby="ats_vacancy_form--lastname-<?php echo $uniqueId; ?>">
        </div>

        <div class="ats_input">
            <label for="email-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--email-<?php echo $uniqueId; ?>"><?php echo $fields['ats_application_email']; ?> <?php $requiredField(); ?></label>
            <input type="email" name="email" id="email-<?php echo $uniqueId; ?>" class="ats_input__control" aria-label="<?php echo $fields['ats_application_email']; ?>" aria-describedby="ats_vacancy_form--email-<?php echo $uniqueId; ?>">
        </div>

        <?php if (!empty($fields['ats_application_phone'])) { ?>
        <div class="ats_input">
            <label for="phone-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--phone-<?php echo $uniqueId; ?>">
                <?php
                    echo $fields['ats_application_phone'];
                    if (!empty($fields['ats_application_phone_should_be_required'])) { $requiredField(); }
                ?>
            </label>
            <div class="ats_phone_input ats_input__control" data-default-country="<?php echo $defaultCountry; ?>" data-flags-url="<?php echo $flagsUrl; ?>" data-locale="<?php echo $translations['locale']; ?>">
                <input type="hidden" name="phone_country_code" value="<?php echo $defaultCountryCode; ?>" class="ats_phone_input__code">
                <button
                    type="button"
                    class="ats_phone_input__selected"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="phone-countries-<?php echo $uniqueId; ?>"
                    aria-label="<?php echo $translations['country_code']; ?>"
                    title="<?php echo $translations['country_code']; ?>"
                >
                    <img class="ats_phone_input__flag" src="<?php echo $flagsUrl . strtolower($defaultCountry); ?>.svg" alt="" width="20" height="15">
                    <span class="ats_phone_input__dial"><?php echo $defaultCountryCode; ?></span>
                    <span class="ats_phone_input__chevron" aria-hidden="true"></span>
                </button>
                <div class="ats_phone_input__dropdown" hidden>
                    <input
                        type="search"
                        class="ats_phone_input__search"
                        placeholder="<?php echo $translations['search_country']; ?>"
                        aria-label="<?php echo $translations['search_country']; ?>"
                        autocomplete="off"
                    >
                    <ul class="ats_phone_input__list" id="phone-countries-<?php echo $uniqueId; ?>" role="listbox" aria-label="<?php echo $translations['country_code']; ?>"></ul>
                </div>
                <input
                    type="tel"
                    name="phone"
                    id="phone-<?php echo $uniqueId; ?>"
                    class="ats_phone_input__number"
                    autocomplete="tel-national"
                    placeholder="6 12345678"
                    aria-label="<?php echo $fields['ats_application_phone']; ?>"
                    aria-describedby="ats_vacancy_form--phone-<?php echo $uniqueId; ?>"
                >
            </div>
        </div>
        <?php } if (!empty($fields['ats_application_motivation'])) { ?>
        <div class="ats_input">
            <label for="motivation-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--motivation-<?php echo $uniqueId; ?>">
                <?php
                    echo $fields['ats_application_motivation'];
                    if (!empty($fields['ats_application_motivation_should_be_required'])) { $requiredField(); }
                ?>
            </label>
            <textarea
                class="ats_input__control"
                name="motivation"
                id="motivation-<?php echo $uniqueId; ?>"
                aria-label="<?php echo $fields['ats_application_motivation']; ?>"
                rows="8"
                aria-describedby="ats_vacancy_form--motivation-<?php echo $uniqueId; ?>"
            ></textarea>
        </div>
        <?php } if (!empty($fields['ats_application_cv'])) {?>
        <div class="ats_input">
            <label for="file-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_vacancy_form--cv-<?php echo $uniqueId; ?>">
                <?php
                    echo $fields['ats_application_cv'];
                    $requiredField(!empty($fields['ats_application_cv_should_be_required']));
                ?>
            </label>
            <div class="ats_input__file">
                <div class="ats_input__file--label-default"><?php echo $text['ats_application_upload_file_text']; ?></div>
                <div class="ats_input__file--label-success"><?php echo $text['ats_application_file_selected_text']; ?></div>
                <div class="ats_input__file--button">Upload</div>
                <input
                    class="ats_input__file--input"
                    type="file"
                    id="file-<?php echo $uniqueId; ?>"
                    aria-label="<?php echo $fields['ats_application_cv']; ?>"
                    aria-describedby="ats_vacancy_form--cv-<?php echo $uniqueId; ?>"
                >
            </div>
        </div>
        <?php } if (!empty($fields['ats_application_language_code'])) { ?>
            <div class="ats_input">
                <label for="language_code-<?php echo $uniqueId; ?>" class="ats_input__label" id="ats_application_language_code-<?php echo $uniqueId; ?>">
                    <?php
                    echo $fields['ats_application_language_code'];
                    if (!empty($fields['ats_application_language_code_should_be_required'])) { $requiredField(); }
                    ?>
                </label>
                <select name="language_code" id="language_code-<?php echo $uniqueId; ?>" aria-describedby="ats_application_language_code-<?php echo $uniqueId; ?>" class="ats_input__select ats_input__control">
                    <?php foreach (Ats_Language_Service::get_instance()->get_all_languages_for_select() as $option) {
                        $selected = $option['value'] === 'NL' ? 'selected' : '';
                        echo "<option {$selected} value=\"{$option['value']}\">{$option['label']}</option>";
                    } ?>
                </select>
            </div>
        <?php } if (!empty($fields['ats_application_terms_and_conditions'])) {
            $termsAndConditionsLink = get_option('ats_terms_and_conditions_link');
            ?>
            <div class="ats_input">
                <div class="ats_input__checkbox">
                    <input
                        name="terms_and_conditions"
                        id="terms_and_conditions-<?php echo $uniqueId; ?>"
                        value="1"
                        class="ats_input__control"
                        type="checkbox"
                        aria-label="<?php echo $fields['ats_application_terms_and_conditions']; ?>"
                        aria-describedby="ats_vacancy_form--terms-and-conditions-<?php echo $uniqueId; ?>"
                    >
                    <?php
                        $checkBoxContent = '<label for="terms_and_conditions-' . $uniqueId . '" class="ats_input__label--large" id="ats_vacancy_form--terms-and-conditions-' . $uniqueId . '">';
                        $checkBoxContent .= empty($termsAndConditionsLink) ? '' : "<a href=\"{$termsAndConditionsLink}\" target=\"_blank\">";
                        $checkBoxContent .= $fields['ats_application_terms_and_conditions'];
                        $checkBoxContent .= empty($termsAndConditionsLink) ? '' : ' &#8599;</a>';
                        $checkBoxContent .= '</label>';
                        echo $checkBoxContent;
                        $requiredField(!empty($fields['ats_application_terms_and_conditions_should_be_required']));
                    ?>
                </div>
            </div>
        <?php } ?>
        <div class="ats_input">
            <input type="hidden" name="cv" class="ats_vacancy_form__cv-input">
            <input type="hidden" name="post-id" value="<?php echo (empty($vacancyId) ? get_the_ID() : $vacancyId); ?>">
            <input type="submit" value="<?php echo $text['ats_application_submit_button_text']; ?>" class="ats_button ats_vacancy_form__submit">
        </div>

        <div class="ats_label__error"></div>
        <?php if (!empty($text['ats_application_confirm_text'])) { ?>
            <div class="ats_vacancy_form__confirm-text">
                <?php echo $text['ats_application_confirm_text']; ?>
            </div>
        <?php }
    if ($forDesigner) { ?>
        </div>
    <?php } else { ?>
        </form>
    <?php } ?>
</div>
<?php if ($forDesigner) { ?>
    <link rel="stylesheet" id="ats-css" href="<?php echo plugin_dir_url(dirname(__DIR__)) . 'dist/app.css'; ?>" media="all">
<?php }