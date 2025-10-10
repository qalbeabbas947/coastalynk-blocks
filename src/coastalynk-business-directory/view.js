document.addEventListener('DOMContentLoaded', function() {
    
    const isMobile = {
            Android: function() {
                return navigator.userAgent.match(/Android/i);
            },
            BlackBerry: function() {
                return navigator.userAgent.match(/BlackBerry/i);
            },
            iOS: function() {
                return navigator.userAgent.match(/iPhone|iPad|iPod/i);
            },
            Opera: function() {
                return navigator.userAgent.match(/Opera Mini/i);
            },
            Windows: function() {
                return navigator.userAgent.match(/IEMobile/i) || navigator.userAgent.match(/WPDesktop/i);
            },
            any: function() {
                return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
            }
        };

    const Directory_Search = {
        elements: document.getElementsByClassName("coastalynk-latest-business-directory-item"),
        button_events: function() {
          /* Optional: Add active class to the current button (highlight it) */
          var container = document.getElementById("coastalynk-business-directory-content-sort-bar");
          var btns = container.getElementsByClassName("coastalynk-business-directory-content-sort-bar-item");
          for (var i = 0; i < btns.length; i++) {
            btns[i].addEventListener("click", function(event) {
              var current = document.getElementsByClassName("coastalynk-business-directory-active");
              
              if( current.length > 0 ) {
                current[0].className = current[0].className.replace(" coastalynk-business-directory-active", "");
              }
              
              event.target.className  += " coastalynk-business-directory-active";
            });
          }
        },
        grid_view_button_click: function() {
          document.getElementById("coastalynk-business-directory-content-sort-bar-grid").addEventListener("click", function() {
            let i;
            for (i = 0; i < Directory_Search.elements.length; i++) {
              //Directory_Search.elements[i].style.width = "33%";
              
              Directory_Search.elements[i].classList.remove('coastalynk-latest-business-directory-item-list');
              Directory_Search.elements[i].classList.add('coastalynk-latest-business-directory-item-grid');
            }
            document.getElementById("coastlynk-directory-items-wrapper").classList.remove('coastalynk-latest-business-directory-items-list-wrapper');
            document.getElementById("coastlynk-directory-items-wrapper").classList.add('coastalynk-latest-business-directory-items-grid-wrapper');

            document.getElementById("coastalynk-business-directory-content-sort-bar-showing-profiles").style.display = "block";
            document.querySelector(".coastalynk-business-directory-sidebar").style.display = 'none';
          });
        },
        listing_view_button_click: function() {
          document.getElementById("coastalynk-business-directory-content-sort-bar-list").addEventListener("click", function() {
            let i;
            for (i = 0; i < Directory_Search.elements.length; i++) {
              //Directory_Search.elements[i].style.width = "100%";

              Directory_Search.elements[i].classList.add('coastalynk-latest-business-directory-item-list');
              Directory_Search.elements[i].classList.remove('coastalynk-latest-business-directory-item-grid');
            }
            document.getElementById("coastlynk-directory-items-wrapper").classList.add('coastalynk-latest-business-directory-items-list-wrapper');
            document.getElementById("coastlynk-directory-items-wrapper").classList.remove('coastalynk-latest-business-directory-items-grid-wrapper');

            document.getElementById("coastalynk-business-directory-content-sort-bar-showing-profiles").style.display = "none";
            document.querySelector(".coastalynk-business-directory-sidebar").style.display = 'block';
          });
        },
        close_popup: function() {
          document.querySelector('.coastalynk-business-directory-sidebar-top-close-link').addEventListener( 'click', (event) => {
            
              document.querySelector(".coastalynk-business-directory-popup-overlay").style.display = 'none';
              document.querySelector(".coastalynk-business-directory-sidebar").classList.remove('coastalynk-business-directory-filter-popup');
              document.querySelector(".coastalynk-business-directory-sidebar").style.display = 'none';
              document.querySelector(".coastalynk-business-directory-sidebar-content-top").style.display = 'none';

              console.log( document.querySelector(".coastalynk-business-directory-sidebar").className );
          });

          document.querySelector('.coastalynk-business-directory-popup-overlay').addEventListener( 'click', () => {
              document.querySelector(".coastalynk-business-directory-popup-overlay").style.display = 'none';
              document.querySelector(".coastalynk-business-directory-sidebar").classList.remove('coastalynk-business-directory-filter-popup');
              document.querySelector(".coastalynk-business-directory-sidebar").style.display = 'none';
              document.querySelector(".coastalynk-business-directory-sidebar-content-top").style.display = 'none';
              console.log( document.querySelector(".coastalynk-business-directory-sidebar").className );
          });
        },
        load_popup: function() {
          document.getElementById("coastalynk-business-directory-content-sort-bar-filter-button").addEventListener( 'click', () => {

              document.querySelector(".coastalynk-business-directory-popup-overlay").style.display = 'block';
              document.querySelector(".coastalynk-business-directory-sidebar").classList.add('coastalynk-business-directory-filter-popup');
              document.querySelector(".coastalynk-business-directory-sidebar").style.display = 'block';
              document.querySelector(".coastalynk-business-directory-sidebar-content-top").style.display = 'flex';
          });
          
        },
        expand_collapse: function() {
          document.querySelectorAll('.coastalynk-business-directory-sidebar-content-item-title').forEach(header => {
              header.addEventListener('click', () => {
                const expandableBox = header.closest('.coastalynk-business-directory-sidebar-content-item');
                expandableBox.classList.toggle('expanded');
              });
            });
        },
        init: function() {
          Directory_Search.button_events();  
          Directory_Search.grid_view_button_click(); 
          Directory_Search.listing_view_button_click(); 
          Directory_Search.load_popup();
          Directory_Search.close_popup();
          Directory_Search.expand_collapse();
          if( Directory_Search.isTablet() || isMobile.any() ) {
            document.getElementById("coastalynk-business-directory-content-sort-bar-grid").click();
          }
        },
        isTablet : function(){
            const userAgent = navigator.userAgent.toLowerCase();
            const isiPad = /ipad/.test(userAgent);
            const isAndroidTablet = /android/.test(userAgent) && !/mobile/.test(userAgent);
            const isWindowsTablet = /windows/.test(userAgent) && /touch/.test(userAgent);
            
            return isiPad || isAndroidTablet || isWindowsTablet;
        }

        
    };

    Directory_Search.init();
});