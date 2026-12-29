<script>
    //.............. owlCarousel start .................//
    jQuery(function($) {
        $('.team-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                },
                1200: {
                    items: 4
                }
            }
        });

        $('.gallery-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                },
                1200: {
                    items: 5
                }
            }
        });

        $('.blogs-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                },
                1200: {
                    items: 3
                }
            }
        });

        $('.activity-carousel').owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 1) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.activity-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                600: {
                    items: 2,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 2) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.activity-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                1000: {
                    items: 3,

                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 3) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.activity-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                }
            },
        });
        
        $('.policy-carousel').owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 1) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.policy-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                600: {
                    items: 2,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 2) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.policy-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                1000: {
                    items: 3,

                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 3) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.policy-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                }
            },
        });
        
        $('.report-carousel').owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 1) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.report-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                600: {
                    items: 2,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 2) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.report-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                1000: {
                    items: 3,

                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 3) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.report-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                }
            },
        });

        $('.other-carousel').owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 1) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.other-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                600: {
                    items: 2,
                    responsiveRefreshRate: 10,
                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 2) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.other-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                },
                1000: {
                    items: 3,

                    onTranslated: function(event) {
                        var currentIndex = event.item.index;
                        var itemsCount = event.item.count;
                        console.log(currentIndex, itemsCount);

                        // Check if the last item is reached
                        if (currentIndex === itemsCount - 3) {
                            setTimeout(function() {
                                // Manually jump to the first item
                                $('.other-carousel').trigger('to.owl.carousel', [0, 500,
                                    true
                                ]);
                            }, 5000);
                        }
                    }
                }
            },
        });

        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: [
                "<i class='fa-solid fa-angles-left'></i>",
                "<i class='fa-solid fa-angles-right'></i>"
            ],
            autoplay: true,
            autoplayHoverPause: true,
            dots: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                },
                1200: {
                    items: 3
                }
            },

        });
    });
    //.............. owlCarousel ends .................//
</script>
