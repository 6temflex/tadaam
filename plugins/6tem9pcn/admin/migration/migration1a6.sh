#!/bin/bash

#----------------------------------------------------------
# set up all the variables
#----------------------------------------------------------
CENTRE="pamiers"
LOGDIR=/home/elcydee/public_html/wp-content/plugins/6tem9pcn/admin/migration/${CENTRE}/

#LOGFILE=${LOGDIR}1.log
#/usr/bin/php /home/elcydee/public_html/wp-content/plugins/6tem9pcn/admin/migration/1-migrationCliRetravailDatasSimples.php >> ${LOGFILE}
#echo "Script 1 termminé dans ${LOGFILE}"

LOGFILE=${LOGDIR}2.log
/usr/bin/php /home/elcydee/public_html/wp-content/plugins/6tem9pcn/admin/migration/2-migrationCliGetCorrespondanceID.php >> ${LOGFILE}
echo "Script 2 termminé dans ${LOGFILE}"

