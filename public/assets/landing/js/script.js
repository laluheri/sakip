$(window).on("load", function () {
    "use strict";


    // HEADER SEARCH

    $(".search-btn").on("click", function () {
        $(".header-search").addClass("active");
        return false;
    });
    $(".search-close-btn").on("click", function () {
        $(".header-search").removeClass("active");
    })

    // STICKY HEADER

    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 1) {
            $("header").addClass("sticky animated slideInDown");
        } else {
            $("header").removeClass("sticky animated slideInDown");
        }
    });

    // CONTACT FORM VALIDATION

    if ($('#login-form').length) {
        $('#login-form').submit(function (e) {
            e.preventDefault();
            var o = new Object();
            var form = '#login-form';

            var name = $('#login-form .name').val();
            var email = $('#login-form .email').val();
            // var phone = $('#login-form .phone').val();

            if (name == '' || email == '') {
                $('#login-form .response').html('<div class="failed">Please fill the required fields.</div>');
                return false;
            }

            $.ajax({
                url: base_url + "/auth/dologin",
                type: "post",
                data: new FormData($('#login-form')[0]),
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function () {
                    $('#login-form .response').html('<div class="text-info"><img src="' + base_url + '/assets/landing/images/preloader.gif"> Loading...</div>');
                },
                success: function (response) {
                    $('form').trigger("reset");

                    if (response.status === "ok") {
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            showHideTransition: 'slide',
                            icon: 'success',
                            loaderBg: '#f96868',
                            position: 'top-right'
                        })
                        setTimeout(function () {
                            window.location.replace(base_url+"/apps/dashboard");
                        }, 2000);
                    } else {
                        $('#login-form .response').fadeIn().html(response.message);
                        setTimeout(function(){
                            $('#login-form .response').fadeOut("slow");
                        }, 5000);
                    }
                },
                error: function () {
                    $('#login-form .response').fadeIn().html(data);
                }
            });
        });
    }

    if ($("#gridReport").length > 0) {
        var gridReportData = JSON.parse($("#gridReport").text());
        $("#gridReport").remove();
        var generatechart = function(chart, judul, data, jenis_rangking, limit){
            var flags = [], unit = [];

            var data_r = [];
            var chartSeriesData = [];
            var chartSeriesColor = [];
            var chartSeries = [], chartUnit=[];
            if (data) {
                var j = 0;
                data.sort(function (a, b) {
                    if (jenis_rangking=='umum') return b.total_rata-a.total_rata; // descending
                    //if (jenis_rangking=='outcome') return b.rata_outcome-a.rata_outcome; // descending
                    if (jenis_rangking=='kinerja') return b.rata_kinerja-a.rata_kinerja; // descending
                    if (jenis_rangking=='fisik') return b.rata_fisik-a.rata_fisik; // descending
                    if (jenis_rangking=='kas') return b.rata_kas-a.rata_kas; // descending
                    if (jenis_rangking=='ultimate') return b.rata_ultimate-a.rata_ultimate; // descending
                    if (jenis_rangking=='inter') return b.rata_inter-a.rata_inter; // descending
                    if (jenis_rangking=='immediate') return b.rata_immediate-a.rata_immediate; // descending
                });
                for (var i = 0; i < data.length; i++) {
                    if (flags[data[i].unit.toUpperCase()]) continue;
                    flags[data[i].unit.toUpperCase()] = true;
                    unit.push(data[i].unit.toUpperCase());
                }

                $.each(data, function (key, value) {
                    if(chartSeriesData.length >= limit){
                        return ;
                    }
                    j++;

                    var color = '#FF530D';
                    if (j != 1) color = '#333333';

                    if (jenis_rangking=='umum') value.total_rata = value.total_rata;
                    // if (jenis_rangking=='outcome') value['total_rata'] = value['rata_outcome'];
                    if (jenis_rangking=='kinerja') value.total_rata = value.rata_kinerja;
                    if (jenis_rangking=='fisik') value.total_rata = value.rata_fisik;
                    if (jenis_rangking=='kas') value.total_rata = value.rata_kas;
                    if (jenis_rangking=='ultimate') value.total_rata = value.rata_ultimate;
                    if (jenis_rangking=='inter') value.total_rata = value.rata_inter;
                    if (jenis_rangking=='immediate') value.total_rata = value.rata_immediate;

                    var u = '<a href="'+base_url +'/sakip/laporan/rangking/'+$("#tahun").val()+'/'+value['id_unit_hash']+'">'+value['unit'].toUpperCase()+'</a>';
                    var l = value.unit.toUpperCase();
                    data_r.push({
                        y: value.total_rata,
                        label: l,
                        colors: color
                    });
                    var seriesColor = color;
                    var series = [l, parseFloat(value.total_rata)];
                    chartSeriesData.push(series);
                    chartSeriesColor.push(color);
                    chartUnit.push(u);
                });
            }

            $('#'+chart).highcharts({
                title:{
                    text:''
                },
                chart: {
                    renderTo: 'container',
                    type: 'bar',
                    backgroundColor: '#fff',
                    events: {
                        load: function() {
                            var categoryHeight = 35;
                            this.update({
                                chart: {
                                    height: categoryHeight * this.pointCount + (this.chartHeight - this.plotHeight)
                                }
                            });
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        dataLabels: {
                            enabled: false
                        },
                        stacking: 'normal',
                        /*colors: ['#FF530D', '#E82C0C', '#FF0000', '#E80C7A', '#E80C7A']*/
                    },
                    series: {
                        dataLabels: {
                            enabled:false,
                        },
                        events: {
                            legendItemClick: function() {
                                return false;
                            }
                        }
                    }
                },
                xAxis: {
                    categories: chartUnit,
                    title: {
                        text: null
                    },
                    crosshair : true,
                    gridLineWidth: 18,
                    paddingWidth: 6,
                    labels: {
                        style: {
                            fontWeight: 'bold',
                            color: ( // theme
                                Highcharts.defaultOptions.title.style &&
                                Highcharts.defaultOptions.title.style.color
                            ) || '#333333'
                        }
                    }

                },
                yAxis: {
                    min: 0,
                    title: {
                        text: '',
                        align: 'high'
                    },
                    stackLabels: {
                        enabled: true,
                        style: {
                            fontWeight: 'bold',
                            color: ( // theme
                                Highcharts.defaultOptions.title.style &&
                                Highcharts.defaultOptions.title.style.color
                            ) || 'black'
                        }
                    },
                    labels: {
                        overflow: 'justify'
                    }
                },
                series: [{
                    name: 'Nilai',
                    pointWidth: 28,
                    data:chartSeriesData,
                    dataLabels: {
                        enabled: false,
                        rotation: 0,
                        color: '#000',
                        align: 'center',
                        format: '{point.y:.2f}', // one decimal
                        y: 0
                    },
                    color: {
                        linearGradient: {
                            x1: 0,
                            x2: 0,
                            y1: 0,
                            y2: 1
                        },
                        stops: [
                            [0, '#fe6d33'],
                            [1, '#ab47bc']
                        ]
                    }
                }],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            navigator: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
        };
        generatechart('contentData', 'Rangking OPD', gridReportData, 'umum', 10);
    }
    
    //  RESPONSIVE MOBILE MENU

    $("header nav ul ul").parent().addClass("active");

    $(".menu-btn").on("click", function () {
        $(".responsive-mobile-menu").toggleClass("active");
        return false;
    });

    $(".close-menu, html").on("click", function () {
        $(".responsive-mobile-menu").removeClass("active");
    });

    $(".responsive-mobile-menu ul ul").parent().addClass("menu-item-has-children");
    $(".responsive-mobile-menu ul li.menu-item-has-children > a").on("click", function () {
        $(this).parent().toggleClass("active").siblings().removeClass("active");
        $(this).next("ul").slideToggle();
        $(this).parent().siblings().find("ul").slideUp();
        return false;
    });

    $(".close-menu, .responsive-mobile-menu").on("click", function (e) {
        e.stopPropagation();
    });


    // PAGE LOADER

    $(".page-loading").fadeOut();

    // SCROLL TO TOP BUTTON

    $('.scrollTop').on("click", function () {
        $('html, body').animate({scrollTop: 0}, 1000);
        return false;
    });

    // handle links with @href started with '#' only
    $(document).on('click', 'a[href^="#"]', function (e) {
        // target element id
        var id = $(this).attr('href');

        // target element
        var $id = $(id);
        if ($id.length === 0) {
            return;
        }

        // prevent standard hash navigation (avoid blinking in IE)
        e.preventDefault();

        // top position relative to the document
        var pos = $id.offset().top;

        // animated top scrolling
        $('body, html').animate({scrollTop: pos});
    });


    // TOGGLE BUTTONS

    $(".toggle").each(function () {
        $(this).find('.content').hide();
        $(this).find('h2:first').addClass('active').next().slideDown(500).parent().addClass("activate");
        $('h2', this).on("click touchstart", function () {
            if ($(this).next().is(':hidden')) {
                $(this).parent().parent().parent().find("h2").removeClass('active').next().slideUp(500).removeClass('animated fadeInUp').parent().removeClass("activate");
                $(this).toggleClass('active').next().slideDown(500).addClass('animated fadeInUp').parent().toggleClass("activate");
            }
        });
    });

    // ANIMATION ON DEFAULT THEME BUTTTON

    $('.btn-default').on('mouseenter', function (e) {
        var parentOffset = $(this).offset(),
            relX = e.pageX - parentOffset.left,
            relY = e.pageY - parentOffset.top;
        $(this).find('span').css({top: relY, left: relX})
    }).on('mouseout', function (e) {
        var parentOffset = $(this).offset(),
            relX = e.pageX - parentOffset.left,
            relY = e.pageY - parentOffset.top;
        $(this).find('span').css({top: relY, left: relX})
    });


});


