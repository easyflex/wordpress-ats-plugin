<div class="ats_vacancy" itemscope itemtype="https://schema.org/JobPosting">
    <?php
    echo (!empty($availableFields) ? Ats_Seo_Service::get_instance()->get_meta_fields_for_job_posting($availableFields) : '');
    if (!empty($availableFields['_ats_vacancy_city']) || !empty($availableFields['_ats_vacancy_street'])) { ?>
    <div class="ats_vacancy__address" itemprop="jobLocation" itemscope itemtype="https://schema.org/Place">
        <?php if (!empty($availableFields['_ats_vacancy_street'])) { ?>
            <div class="ats_vacancy__address--street" itemprop="address">
                <?php
                    echo $availableFields['_ats_vacancy_street'];
                    if (!empty($availableFields['_ats_vacancy_house_number'])) {
                        echo  '<br>' . $availableFields['_ats_vacancy_house_number'] . '<br>';
                    }

                    if (!empty($availableFields['_ats_vacancy_house_number_addition'])) {
                        echo $availableFields['_ats_vacancy_house_number_addition'];
                    }
                ?>
            </div>
        <?php } if (!empty($availableFields['_ats_vacancy_city'])) { ?>
            <div class="ats_vacancy__address--city" itemprop="addressLocality">
                <?php echo $availableFields['_ats_vacancy_city']; ?>
            </div>
        <?php } ?>
    </div>
    <?php } if (!empty($availableFields['post_content'])) { ?>
        <div class="ats_vacancy__description" itemprop="description">
           <?php echo $availableFields['post_content']; ?>
        </div>
    <?php } ?>
    <ul class="ats_vacancy__details">
        <?php if (!empty($availableFields['_ats_vacancy_id'])) { ?>
            <li class="ats_vacancy__details--single">
                <?php echo $availableFields['_ats_vacancy_id']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_employment_code'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="employmentType">
                <?php echo $availableFields['_ats_vacancy_employment_code']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_start'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="employmentStartDate">
                <?php echo $availableFields['_ats_vacancy_start']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_end'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="employmentEndDate">
                <?php echo $availableFields['_ats_vacancy_end']; ?>
            </li>
        <?php } if (!empty($availableFields['post_date'])) { ?>
            <li class="ats_vacancy__details--single">
                <?php echo $availableFields['post_date']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_deadline'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="validThrough">
                <?php echo $availableFields['_ats_vacancy_deadline']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_hours_a_week_min'])) { ?>
            <li class="ats_vacancy__details--single">
                <?php echo $availableFields['_ats_vacancy_hours_a_week_min']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_hours_a_week_max'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="workHours">
                <?php echo $availableFields['_ats_vacancy_hours_a_week_max']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_salary_type'])) { ?>
            <li class="ats_vacancy__details--single">
                <?php echo $availableFields['_ats_vacancy_salary_type']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_salary_min'])) { ?>
            <li class="ats_vacancy__details--single">
                <?php echo $availableFields['_ats_vacancy_salary_min']; ?>
            </li>
        <?php } if (!empty($availableFields['_ats_vacancy_salary_max'])) { ?>
            <li class="ats_vacancy__details--single" itemprop="baseSalary">
                <?php echo $availableFields['_ats_vacancy_salary_max']; ?>
            </li>
        <?php } ?>
    </ul>
    <?php include 'components/application-form.php'; ?>
</div>