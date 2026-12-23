
jQuery(document).ready(function(jQuery) {

    // Date pickers initialisation
    jQuery( "#startDate" ).datepicker({
        closeText: objectL10n.closeText,
        currentText: objectL10n.currentText,
        monthNames: objectL10n.monthNames,
        monthNamesShort: objectL10n.monthNamesShort,
        dayNames: objectL10n.dayNames,
        dayNamesShort: objectL10n.dayNamesShort,
        dayNamesMin: objectL10n.dayNamesMin,
        dateFormat: objectL10n.dateFormat,
        firstDay: objectL10n.firstDay,
        isRTL: objectL10n.isRTL,
        onClose: function( selectedDate ) {
            jQuery( "#endDate" ).datepicker( "option", "minDate", selectedDate );
        }
    });

    jQuery( "#endDate" ).datepicker({
        closeText: objectL10n.closeText,
        currentText: objectL10n.currentText,
        monthNames: objectL10n.monthNames,
        monthNamesShort: objectL10n.monthNamesShort,
        dayNames: objectL10n.dayNames,
        dayNamesShort: objectL10n.dayNamesShort,
        dayNamesMin: objectL10n.dayNamesMin,
        dateFormat: objectL10n.dateFormat,
        firstDay: objectL10n.firstDay,
        isRTL: objectL10n.isRTL,
        onClose: function( selectedDate ) {
            jQuery( "#startDate" ).datepicker( "option", "maxDate", selectedDate );
        }
    });

    // Define max and min dates for date pickers
    
    if(jQuery("#startDay").val().length == 0)
        jQuery("#startDate").datepicker( "setDate" , new Date() );

    // console.log(jQuery( "#endDate" ).datepicker('getDate'));


});