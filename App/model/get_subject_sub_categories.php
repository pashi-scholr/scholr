<?php
require '../controller/config.php'; // include your DB connection and helper functions

if (isset($_POST['main_category_id'])) {
    $main_id = intval($_POST['main_category_id']);
    $sub_categories = selectAllSubCategoriesASC('subject_sub_categories', ['category_id' => $main_id]);

    $options = '<option value="">-- Select Sub Category --</option>';
    foreach ($sub_categories as $sub) {
        $options .= '<option value="' . $sub['id'] . '">' . $sub['sub_category_name'] . '</option>';
    }
    echo $options;
}
