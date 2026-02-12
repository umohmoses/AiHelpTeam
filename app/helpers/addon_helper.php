<?php
function addon_model(){
	return new Addon;
}

function addons(){
	$model = addon_model();
	$results = $model->getAddons();
	return $results;
}

function addon($addon_id){
	$model = addon_model();
	$row = $model->getAddonById($addon_id);
	return $row;
}

function addon_by_name($addon_name){
	$model = addon_model();
	$row = $model->getAddonByName($addon_name);
	return $row;
}

function is_addon_activated($addon_name){
	$is_addon_active = FALSE;
	if(addon_by_name($addon_name) && addon_by_name($addon_name)->addon_status_id==1){
		$is_addon_active = TRUE;
	}
	return $is_addon_active;
}
