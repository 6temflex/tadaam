<?php
// ------------------------------------------------------------------------------
//
// STATISTIQUES 
// CAS 0  
//
// ------------------------------------------------------------------------------
global $wp_query;
extract( $wp_query->query_vars );
$whichStat  = get_query_var('whichStat');


    // ---------------------------------------------------
    // TAUX D'OCCUPATION TOTALE
    // ---------------------------------------------------
    
 ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2" ></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-stacked100@1.0.0"></script>
    <!-- <script src="https://rawgit.com/chartjs/chartjs.github.io/master/dist/master/Chart.min.js"></script> -->
    <script    src="https://cdn.jsdelivr.net/npm/chartjs-plugin-piechart-outlabels"  ></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>

   <!--  <script src="../wp-content/themes/conciergerie/js/jquery-nice-select-1.1.0/js/jquery.nice-select.js"></script>
    <link rel="stylesheet" href="../wp-content/themes/conciergerie/js/jquery-nice-select-1.1.0/css/nice-select.css">
 -->

<?php 

        // ------------------------------------
        // liste des boxs libres
        // ------------------------------------
        $tabBoxLibres               = get_option( "tabBoxLibres"            , [] );    
        // ------------------------------------
        // NB par dimension
        // ------------------------------------
        $dimensionLabel             = get_option( "dimensionLabel"          , [] );
        $dimensionNB                = get_option( "dimensionNB"             , [] );
        $dimensionOccupe            = get_option( "dimensionOccupe"         , [] );
        // ------------------------------------
        // doughnut occupation des boxs
        // ------------------------------------
        $tabOccupationTotaleDatas   = get_option( "tabOccupationTotaleDatas"  , [] );
        $tabOccupationTotaleLabels  = get_option( "tabOccupationTotaleLabels" , [] );
        // ------------------------------------
        //  enregistrement des CAs
        // ------------------------------------
        $tabCA          = get_option( "tabCA"           , [] );
        $tabCAYear      = get_option( "tabCAYear"       , [] );
        // MESSSAGES NONS LUS
        $laMessagerie = new cMessagerie(); 
        $tabMessagesNonLus = $laMessagerie->allUnreadByMe("client", false);

    // ------------------------------------------------------------------------------
    // AFFICHAGE
    // ------------------------------------------------------------------------------
?>
    <div class="white row">
        <div class="col-md-6 bg-light rounded-4"  style="min-height: 500px;" >
            <canvas id="zoneOccupationTotale"></canvas>
        </div>   
        <div class="col-md-6 bg-light rounded-4"  style="min-height: 500px;">
            <canvas id="zoneOccupationParDimension"></canvas>
        </div>   
    </div>


    <div class=" row mt-1 px-0">
        <div class="col-md-6 pl-0 text-black rounded-4"  style="min-height: 400px;">
<?php
            // ------------------------------------------------------------------------------
            // Messages non lus
            // ------------------------------------------------------------------------------
            if (count($tabMessagesNonLus) > 0)
            {
?>       
            <div class="card shadow-0 bg-light mb-1">
                <div class="card-body">
                    <h4 >Derniers messages non lus</h4><hr>
<?php
                    
                    foreach ($tabMessagesNonLus as $key => $unMessage) 
                    {
?>       
                        <p>
                            <i class="fa-sharp fa-thin fa-calendar-days"></i> <?php echo $unMessage["dateObject"]->format("d/m/Y") ; ?> 
                            | 
                            <i class="fa-sharp fa-thin fa-user"></i> <a href="<?php echo get_permalink($unMessage["clientID"]); ?>">
                                <?php echo cClient::getStaticNomPrenom($unMessage["clientID"]) ; ?>
                            </a>
                        <br>
                            <?php echo $unMessage["message"] ; ?> 
                        </p>
                        <hr>
<?php
                    }
?>       
                    <p>            
                </div>
            </div>
<?php
            }
            // ------------------------------------------------------------------------------
            // Boxs libres
            // ------------------------------------------------------------------------------
?>       

            <div class="card shadow-0">
                <div class="card-body">
                    <h4 >Liste des Box libres 
                        <span class=" badge rounded-pill badge-danger">
                        <?php echo $tabOccupationTotaleDatas[1] ;//$nbBoxs-$occupe; ?>
                        </span>
                    </h4>
                          <div class="table-responsive" style="border-top: 0;">
                          <table class="table " style="border-top: 0;">
                            <thead class="bg-light" style="border-top: 0;">
                              <tr>
                                    <?php
                                        foreach ($tabBoxLibres as $key => $uneDime) 
                                        {
                                            echo '<th scope="'.$key.'">'.$key.'</th>';
                                        }
                                    ?>        
                              </tr>
                            </thead>
                            <tbody style="border-top: 0;">
                              <tr style="border-top: 0;">   
                        <?php
                            foreach ($tabBoxLibres as $key => $uneDime) 
                            {
                                echo '<td  style="border-top: 0;">';
                                foreach ($uneDime as $key2 => $value) 
                                {
                        ?>        
                                    <span class="badge rounded-pill badge-vert-clair ts-09em mb-1 px-1"><?php echo $value; ?></span>
                        <?php         
                                }
                                echo "</td>";
                            } 
                        ?>        
                              </tr>
                          </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card mt-1 shadow-0">
                <div class="card-body">
                    <h4 >Liste factures impayées
                        <span class=" badge rounded-pill badge-danger">
                        <?php //echo count($tabBoxLibres); ?>
                        </span>
                    </h4><hr>

                </div>
            </div>
        </div>    
        <div class="col-md-6 pr-0 rounded-4"  style="min-height: 400px;">
            <div class="card shadow-0">
                <div class="card-body">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                      <div class="p-3 badge-primary rounded-4">
                        <i class="fas fa-dollar-sign fa-lg fa-fw"></i>
                      </div>
                    </div>
                    <div class="flex-grow-1 ms-4">
                      <p class="text-muted mb-1">CA TTC</p>
                      <h2 class="mb-0">
                        <?php 
                            echo $tabCA[date("m")]; 
                        ?> €
                        <span class=" text-muted" style="font-size: 0.875rem">ce mois-ci</span>
                         
                        <span class="text-muted ml-1" style="font-size: 0.875rem"><?php echo $tabCA[date("m",strtotime("first day of previous month"))]; ?> € mois précedent</span>

                      </h2>
                      <h4>

                        <?php 
                            // print_r($tabCAYear);
                            echo $tabCAYear[date("Y")]; 
                        ?> €

                        <span class=" text-muted" style="font-size: 0.875rem">cette année</span>
                        <span class="text-muted ml-1" style="font-size: 0.875rem"><?php echo $tabCAYear[date("Y",strtotime("first day of last year"))]; ?> € année précedent</span>
                       
                    </h4>
                    </div>
                  </div>
                </div>
            </div>

            <div class="card shadow-0 mt-1">
                <div class="card-body" style="height: 200px;">
                     <canvas id="zoneCAAnnuel"></canvas>
                </div>
                <div class="card-body" style="height: 200px;">
                     <canvas id="zoneCAYear"></canvas>
                </div>
                
            </div>
        </div>   

        
    </div>

<script>
    // $(document).ready(function() {
    //     $('select').niceSelect();
    // });


    var dataOccupationTotale = 
    {
        labels: <?php echo json_encode($tabOccupationTotaleLabels); ?>,
          datasets: [
          {
            label: "TOP 20 COM TTC",
            data:<?php echo json_encode($tabOccupationTotaleDatas); ?>,
            backgroundColor: [
              'rgb(255, 99, 132)',
              'rgba(105, 158, 155, 1)',
            ],
            hoverOffset: 4           
          }]
    };


    const configOccupationTotale = {
      type: 'doughnut',
      data: dataOccupationTotale,
      options: 
      {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          },
          title: {
            display: true,
            text: 'Occupation totale'
          }
        }
      },
    };


var ctxLCom = document.getElementById("zoneOccupationTotale").getContext('2d');
const chartOccupationTotale = new Chart(ctxLCom, {
    type: 'doughnut',
    data: dataOccupationTotale,
    options: 
    {
        responsive: true,
        plugins: 
        {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Occupation totale'
            },
            tooltip: {
                callbacks: {
                    //footer: footer,
                }
            },

        }
    },    
});





const chartOccupationParDimension = new Chart(
    document.getElementById('zoneOccupationParDimension'),
    {
      type: 'radar',
      options: 
      {
            r: 
                {
                    min: 0, // MIN
                    //max: 5, // MAX
                    beginAtZero: true,
                    angleLines: 
                    {
                         display: true,
                         // color: 'red',
                    },
                    grid: 
                    {
                       circular: true,
                    },
                    ticks: 
                    {
                       stepSize: 1, // the number of step
                    },
                },
        animation: true,
        plugins: {
          legend: {
            display: true
          },
          tooltip: {
            enabled: true
          },
          title: {
            display: true,
            text: 'Occupation selon la dimension'
          }
        }
      },
      data: {
        labels: <?php echo json_encode($dimensionLabel); ?>,
        datasets: [
            {
                label: 'Nombre occupés',
                data: <?php echo json_encode($dimensionOccupe); ?>
                 ,backgroundColor: [ 'rgba(255, 99, 132,.7)'],
            },
            {
                label: 'Nombre total',
                data: <?php echo json_encode($dimensionNB); ?>
                ,backgroundColor: ['rgba(105, 158, 155, .3)']           
          }
        ]
      }
    }
  );




var ctxLCA = document.getElementById("zoneCAAnnuel").getContext('2d');
    var myLineChartCA = new Chart(ctxLCA, 
    {
        type: 'bar',
        data: 
        {
            labels: <?php echo json_encode(array_keys($tabCA)); ?>,
            datasets: [
            {
                label: 'CA TTC',
                data: <?php echo json_encode(array_values($tabCA)); ?>
                 ,backgroundColor: [ 'rgba(255, 99, 132,1)'],
            },]
        },
        
        options: 
        {
            plugins: {
                title: {
                    display: true,
                    text: "CA TTC (12 derniers mois)"
                },
                legend: 
                {
                            display:false

                },
            },
            maintainAspectRatio: false,

            layout: 
            {
                padding: {bottom : 5,top:5}
            },
            indexAxis: 'x',
            barValueSpacing: 20,
            scales: 
            {
                x: 
                {
                    stacked: false,
                },
                y: 
                {
                    stacked: false,
                    grid: {
                    },

                }
            },
            
            animations: 
            {
                y: 
                {
                    easing: 'easeInOutElastic',
                    from: (ctx) => 
                    {
                        if (ctx.type === 'data') 
                        {
                            if (ctx.mode === 'default' && !ctx.dropped) 
                            {
                                ctx.dropped = true;
                                return 0;
                            }
                        }
                    }
                }
            },
        },
    });




var ctxLCA = document.getElementById("zoneCAYear").getContext('2d');
    var myLineChartCA = new Chart(ctxLCA, 
    {
        type: 'bar',
        data: 
        {
            labels: <?php echo json_encode(array_keys($tabCAYear)); ?>,
            datasets: [
            {
                label: 'CA TTC',
                data: <?php echo json_encode(array_values($tabCAYear)); ?>
                 ,backgroundColor: [ 'rgba(255, 99, 132,1)'],
            },]
        },
        
        options: 
        {
            plugins: {
                title: {
                    display: true,
                    text: "CA TTC (par année)"
                },
                legend: 
                {
                            display:false

                },
            },
            maintainAspectRatio: false,

            layout: 
            {
                padding: {bottom : 5,top:5}
            },
            indexAxis: 'x',
            barValueSpacing: 20,
            scales: 
            {
                x: 
                {
                    stacked: false,
                },
                y: 
                {
                    stacked: false,
                    grid: {
                       
                    },

                }
            },
            
            animations: 
            {
                y: 
                {
                    easing: 'easeInOutElastic',
                    from: (ctx) => 
                    {
                        if (ctx.type === 'data') 
                        {
                            if (ctx.mode === 'default' && !ctx.dropped) 
                            {
                                ctx.dropped = true;
                                return 0;
                            }
                        }
                    }
                }
            },
        },
    });

</script>