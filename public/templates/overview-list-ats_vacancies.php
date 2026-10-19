<?php
    $readMoreText = get_query_var('ats_read_more');
    $vacancies    = get_query_var('ats_vacancies');
    $wordsPreview = get_option('ats_vacancy_word_length_preview', 10);
?>

<div class="ats_vacancy_overview ats_grid__list" itemscope itemtype="https://schema.org/CollectionPage">
    <?php foreach ($vacancies as $postId => $vacancy) { ?>
        <a href="<?php echo $vacancy['link']; ?>" class="ats_vacancy_overview__single" itemprop="mainEntity" itemscope itemtype="https://schema.org/JobPosting">
            <?php echo Ats_Seo_Service::get_instance()->get_meta_fields_for_job_posting($vacancy, $postId); ?>
            <?php if (!empty($vacancy['post_title'])) { ?>
                <h3 class="ats_vacancy_overview__single--title" itemprop="title">
                    <?php echo $vacancy['post_title']; ?>
                </h3>
            <?php } ?>
            <div class="ats_vacancy_overview__single--description" itemprop="description">
                <?php if (!empty($vacancy['post_content'])) { ?>
                    <?php echo wp_trim_words(str_replace(['<br>', '<br/>', '<br />'], ' ', $vacancy['post_content']), $wordsPreview, '...'); ?>
                <?php } ?>
                <div class="ats_vacancy_overview__single--tags">
                    <?php if (!empty($vacancy['_ats_vacancy_employment_code'])) { ?>
                        <small class="ats_label__tag" itemprop="employmentType">
                            <?php echo $vacancy['_ats_vacancy_employment_code']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_hours_a_week_min'])) { ?>
                        <small class="ats_label__tag">
                            <?php echo $vacancy['_ats_vacancy_hours_a_week_min']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_hours_a_week_max'])) { ?>
                        <small class="ats_label__tag" itemprop="workHours">
                            <?php echo $vacancy['_ats_vacancy_hours_a_week_max']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_salary_min'])) { ?>
                        <small class="ats_label__tag">
                            <?php echo $vacancy['_ats_vacancy_salary_min']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_salary_max'])) { ?>
                        <small class="ats_label__tag" itemprop="baseSalary">
                            <?php echo $vacancy['_ats_vacancy_salary_max']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_salary_type'])) { ?>
                        <small class="ats_label__tag">
                            <?php echo $vacancy['_ats_vacancy_salary_type']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_start'])) { ?>
                        <small class="ats_label__tag" itemprop="employmentStartDate">
                            <?php echo $vacancy['_ats_vacancy_start']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_end'])) { ?>
                        <small class="ats_label__tag" itemprop="employmentEndDate">
                            <?php echo $vacancy['_ats_vacancy_end']; ?>
                        </small>
                    <?php } if (!empty($vacancy['post_date'])) { ?>
                        <small class="ats_label__tag" itemprop="datePosted">
                            <?php echo $vacancy['post_date']; ?>
                        </small>
                    <?php } if (!empty($vacancy['_ats_vacancy_deadline'])) { ?>
                        <small class="ats_label__tag" itemprop="validThrough">
                            <?php echo $vacancy['_ats_vacancy_deadline']; ?>
                        </small>
                    <?php } ?>
                    <?php if (!empty($vacancy['_ats_vacancy_city'])) { ?>
                    <div itemprop="jobLocation" itemscope itemtype="https://schema.org/Place">
                        <small class="ats_label__tag" itemprop="addressLocality">
                            <?php echo $vacancy['_ats_vacancy_city']; ?>
                        </small>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="ats_vacancy_overview__single--actions">
                <button class="ats_button__small">
                    <?php $readMoreText(); ?>
                </button>
            </div>
        </a>
    <?php } ?>
</div>
