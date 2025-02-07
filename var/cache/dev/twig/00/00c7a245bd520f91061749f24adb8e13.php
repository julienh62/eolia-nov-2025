<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* admin/admin_agenda/index.html.twig */
class __TwigTemplate_1a76dd8fccc671190878ea0ff7913435 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_agenda/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_agenda/index.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_agenda/index.html.twig", 1);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    public function block_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        echo "eoliacalendar!";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 5
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        echo "    ";
        // line 7
        echo "    ";
        // line 8
        echo "
    <div id=\"calendrier\"> </div>
      <a class=\"fc-timegrid-event fc-v-event fc-event fc-event-draggable fc-event-resizable fc-event-start fc-event-end fc-event-future\"></a>

   <style>
        #calendrier {
            min-height:120em;
            min-width:160em;
        }


    /* Masquer les lignes des heures entre 0h et 6h du matin */
  
    .fc-timegrid-slot[data-time=\"00:00:00\"],
    .fc-timegrid-slot[data-time=\"00:30:00\"],
    .fc-timegrid-slot[data-time=\"01:00:00\"],
    .fc-timegrid-slot[data-time=\"01:30:00\"],
    .fc-timegrid-slot[data-time=\"02:00:00\"],
    .fc-timegrid-slot[data-time=\"02:30:00\"],
    .fc-timegrid-slot[data-time=\"03:00:00\"],
    .fc-timegrid-slot[data-time=\"03:30:00\"],
    .fc-timegrid-slot[data-time=\"04:00:00\"],
    .fc-timegrid-slot[data-time=\"04:30:00\"],
    .fc-timegrid-slot[data-time=\"05:00:00\"],
    .fc-timegrid-slot[data-time=\"05:30:00\"],
    .fc-timegrid-slot[data-time=\"06:00:00\"],
    .fc-timegrid-slot[data-time=\"06:30:00\"],
    .fc-timegrid-slot[data-time^=\"23\"],
    .fc-timegrid-slot[data-time^=\"22:30\"],
    .fc-timegrid-slot[data-time^=\"22:00\"] ,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-lane,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(6) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-timegrid-slot-minor,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(6) > td.fc-timegrid-slot.fc-timegrid-slot-lane.fc-timegrid-slot-minor,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7),
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink > div,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink > div > div,

    {
        display: none;
    }
    



        .fc-timegrid-event {
            /* Transition pour une modification fluide */
            transition: background-color 0.3s;
        }
        .event-info {
            font-size: 3rem;
            color:white;
            text-shadow: 1px 1px 1px black;
        }
        .event-staffs {
            text-align:left;
        }

        .flex-container {
          display: flex;
           justify-content: flex-start;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 73
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 74
        echo "    ";
        $this->displayParentBlock("javascripts", $context, $blocks);
        echo "
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js\"></script>

    <script>
        console.log(\"coucou\");

        let calendarElt = document.querySelector(\"#calendrier\");
        let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");
        let calendar;
        let quantityCommanded; // Déclarer quantityCommanded en dehors de la fonction window.onload
        let totalPlace; // Déclarer totalPlace en dehors de la fonction window.onload

        function updateCalendarDuration() {
            if (mediaQuery.matches) {
                calendar.changeView('timeGridThreeDay');
            } else {
                calendar.changeView('timeGridWeek');
            }
        }

        const horairesMaréeBasse = ";
        // line 94
        echo (isset($context["horairesMaréeBasse"]) || array_key_exists("horairesMaréeBasse", $context) ? $context["horairesMaréeBasse"] : (function () { throw new RuntimeError('Variable "horairesMaréeBasse" does not exist.', 94, $this->source); })());
        echo ";
        console.log('horairesMaréeBasse', horairesMaréeBasse);

        function ajouterHorairesMaréeBasse() {
            const joursSemaine = document.querySelectorAll('.fc-col-header-cell');
            joursSemaine.forEach(jour => {
                const dateJour = jour.getAttribute('data-date');
                if (horairesMaréeBasse[dateJour]) {
                    const spanHoraireMarée = document.createElement('span');
                    spanHoraireMarée.textContent = horairesMaréeBasse[dateJour];
                    spanHoraireMarée.classList.add('tide-hour');
                    jour.querySelector('.fc-scrollgrid-sync-inner').appendChild(spanHoraireMarée);
                }
            });
        }
window.onload = () => {
       function rgbToHex(rgb) {
    // Séparez les valeurs RGB en composantes individuelles
    const rgbArray = rgb.match(/\\d+/g);

    // Convertir les composantes en valeurs hexadécimales
    const hex = rgbArray.map(component => {
        let hexComponent = parseInt(component).toString(16); // Convertir en hexadécimal
        return hexComponent.length === 1 ? \"0\" + hexComponent : hexComponent; // Ajouter un zéro à gauche si nécessaire
    });

    // Concaténer les valeurs hexadécimales pour former la couleur hexadécimale complète
    return \"#\" + hex.join(\"\");
}

function darkenColor(rgb, factor) {
    const rgbArray = rgb.match(/\\d+/g).map(Number);
    const darkenedRgbArray = rgbArray.map(component => Math.max(0, component - factor));
    return `rgb(\${darkenedRgbArray.join(\", \")})`;
}

function applyColorChanges() {
    const eventInfos = document.querySelectorAll('.fc-timegrid-event .event-info');
    const eventElements = document.querySelectorAll('.fc-timegrid-event.fc-v-event.fc-event.fc-event-draggable.fc-event-resizable.fc-event-start.fc-event-end.fc-event-future');

    const quantities = []; // Tableau pour stocker les quantités et les places
    eventInfos.forEach(eventInfo => {
        const quantityCommanded = eventInfo.getAttribute('data-quantity-commanded');
        const totalPlace = eventInfo.getAttribute('data-total-place');
        console.log('quantityCommanded', quantityCommanded);
        console.log('totalPlace', totalPlace);

        // Ajouter les valeurs au tableau
        quantities.push({ quantityCommanded, totalPlace });
    });

    eventElements.forEach((eventElement, index) => {
        if (quantities[index]) {
            const { quantityCommanded, totalPlace } = quantities[index];
            if (quantityCommanded && totalPlace) {
                const currentColor = getComputedStyle(eventElement).backgroundColor;
                console.log('Couleur de fond actuelle (RGB):', currentColor);

                const ratio = quantityCommanded / totalPlace;
                if (ratio > 0.75) {
                    // Assombrir davantage
                    eventElement.style.backgroundColor = darkenColor(currentColor, 100);
                } else if (ratio > 0.5) {
                    // Assombrir un peu
                    eventElement.style.backgroundColor = darkenColor(currentColor, 50);
                }
            }
        } else {
            console.warn(`No quantity data available for eventElement at index \${index}`);
        }
    });
}

window.onload = applyColorChanges;



            calendar = new FullCalendar.Calendar(calendarElt, {
                   slotMinTime: '06:00', 
              eventContent: function (arg) {
                        let quantityCommanded = arg.event.extendedProps.quantityCommanded;
                        let totalPlace = arg.event.extendedProps.totalPlace;
                        let stock = arg.event.extendedProps.stock;
                        let staffs = arg.event.extendedProps.staffs;

                        // Vérifier si les valeurs sont définies
                        if (quantityCommanded === null || quantityCommanded === undefined) {
                            quantityCommanded = 0;
                        }
                        if (totalPlace === null || totalPlace === undefined) {
                            totalPlace = 0;
                        }
                        if (stock === null || stock === undefined) {
                            stock = 0;
                        }
                        if (staffs === null || staffs === undefined) {
                            staffs = \"Aucun staff\";
                        }

                        // Convertir en entiers
                        quantityCommanded = parseInt(quantityCommanded);
                       
                        stock = parseInt(stock);

                         // Calcul de totalPlace en ajoutant stock et quantityCommanded
                         totalPlace = stock + quantityCommanded;

                        // Créer le contenu HTML
                        let contentHtml = '<div class=\"event-info\" data-quantity-commanded=\"' + quantityCommanded + '\" data-total-place=\"' + totalPlace + '\" data-stock=\"' + stock + '\" data-staffs=\"' + staffs + '\">';
                        //contentHtml += '<div class=\"event-title\">' + arg.event.title + '</div>';
                     //   contentHtml += '<div class=\"event-stock\">Stock: ' + stock + '</div>';
                     contentHtml += '<div class =\"flex-container\">';
                        contentHtml += '<div class=\"event-quantity\">' + quantityCommanded  + ' / ' + '</div>';
                        contentHtml += '<div class=\"event-total\">'  + totalPlace + '</div>';
                        contentHtml += '</div>';
                        contentHtml += '<div class=\"event-staffs\">' + staffs + '</div>';
                        contentHtml += '</div>';

                        return { html: contentHtml };
                    },

   
                  initialView: 'timeGridWeek',
                views: {
                            timeGridWeek: {
                        type: 'timeGrid',
                        duration: { days: 7 }
                    },
                     timeGridThreeDay: {
                        type: 'timeGrid',
                        duration: { days: 3 }
                    },
                    timeGridOneDay: {
                            type: 'timeGrid',
                            duration: { days: 1 }
                        },
                },
                locale: 'fr',
                timeZone: 'Europe/Paris',
                headerToolbar: {
                    start: 'prev,next today',
                    center: 'title',
                    end: 'dayGridMonth,timeGridWeek,timeGridThreeDay,timeGridOneDay'
                },
                buttonText: {
                    today: 'Aujourd\\'hui',
                   timeGridOneDay: '1 jour', 
                   timeGridThreeDay: '3 jours',
                     timeGridWeek: '7 jours', 
                       month: 'Mois',  
                },
                events: ";
        // line 245
        echo (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 245, $this->source); })());
        echo ",
                editable: true,
                eventResizableFromStart: true,
                eventClick: function(e) {
                    let id = encodeURIComponent(e.event.id);
                    let url = \"https://jereservemonactivite.fr/admin/agendadetail/\" + id;
                    window.location.href = url;
                },
                dateClick: function(info) {
                    let clickedDate = moment(info.date).format('YYYY-MM-DD HH:mm');
                    console.log('Clicked date:', clickedDate);
                    document.cookie = `clickedDate=\${encodeURIComponent(clickedDate)}; path=/; SameSite=None; Secure`;
                    let baseUrl = 'https://jereservemonactivite.fr/admin/';
                    let path = 'createCalendarChoose';
                    let url = baseUrl + encodeURIComponent(path);
                    window.location.href = url;
                }



            });



   


                 
   




            calendar.render();


                    ajouterHorairesMaréeBasse();
                            // Appeler la fonction applyColorChanges() après avoir ajouté les attributs de données
            applyColorChanges();
           

        };
       
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/admin_agenda/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  354 => 245,  200 => 94,  176 => 74,  166 => 73,  93 => 8,  91 => 7,  89 => 6,  79 => 5,  60 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}eoliacalendar!{% endblock %}

{% block body %}
    {# me donne le json de data #}
    {# {{dump(data)}} #}

    <div id=\"calendrier\"> </div>
      <a class=\"fc-timegrid-event fc-v-event fc-event fc-event-draggable fc-event-resizable fc-event-start fc-event-end fc-event-future\"></a>

   <style>
        #calendrier {
            min-height:120em;
            min-width:160em;
        }


    /* Masquer les lignes des heures entre 0h et 6h du matin */
  
    .fc-timegrid-slot[data-time=\"00:00:00\"],
    .fc-timegrid-slot[data-time=\"00:30:00\"],
    .fc-timegrid-slot[data-time=\"01:00:00\"],
    .fc-timegrid-slot[data-time=\"01:30:00\"],
    .fc-timegrid-slot[data-time=\"02:00:00\"],
    .fc-timegrid-slot[data-time=\"02:30:00\"],
    .fc-timegrid-slot[data-time=\"03:00:00\"],
    .fc-timegrid-slot[data-time=\"03:30:00\"],
    .fc-timegrid-slot[data-time=\"04:00:00\"],
    .fc-timegrid-slot[data-time=\"04:30:00\"],
    .fc-timegrid-slot[data-time=\"05:00:00\"],
    .fc-timegrid-slot[data-time=\"05:30:00\"],
    .fc-timegrid-slot[data-time=\"06:00:00\"],
    .fc-timegrid-slot[data-time=\"06:30:00\"],
    .fc-timegrid-slot[data-time^=\"23\"],
    .fc-timegrid-slot[data-time^=\"22:30\"],
    .fc-timegrid-slot[data-time^=\"22:00\"] ,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-lane,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(6) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-timegrid-slot-minor,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(6) > td.fc-timegrid-slot.fc-timegrid-slot-lane.fc-timegrid-slot-minor,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7),
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink > div,
#calendrier > div.fc-view-harness.fc-view-harness-active > div > table > tbody > tr.fc-scrollgrid-section.fc-scrollgrid-section-body.fc-scrollgrid-section-liquid > td > div > div > div > div.fc-timegrid-slots > table > tbody > tr:nth-child(7) > td.fc-timegrid-slot.fc-timegrid-slot-label.fc-scrollgrid-shrink > div > div,

    {
        display: none;
    }
    



        .fc-timegrid-event {
            /* Transition pour une modification fluide */
            transition: background-color 0.3s;
        }
        .event-info {
            font-size: 3rem;
            color:white;
            text-shadow: 1px 1px 1px black;
        }
        .event-staffs {
            text-align:left;
        }

        .flex-container {
          display: flex;
           justify-content: flex-start;
        }
    </style>
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js\"></script>

    <script>
        console.log(\"coucou\");

        let calendarElt = document.querySelector(\"#calendrier\");
        let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");
        let calendar;
        let quantityCommanded; // Déclarer quantityCommanded en dehors de la fonction window.onload
        let totalPlace; // Déclarer totalPlace en dehors de la fonction window.onload

        function updateCalendarDuration() {
            if (mediaQuery.matches) {
                calendar.changeView('timeGridThreeDay');
            } else {
                calendar.changeView('timeGridWeek');
            }
        }

        const horairesMaréeBasse = {{ horairesMaréeBasse|raw }};
        console.log('horairesMaréeBasse', horairesMaréeBasse);

        function ajouterHorairesMaréeBasse() {
            const joursSemaine = document.querySelectorAll('.fc-col-header-cell');
            joursSemaine.forEach(jour => {
                const dateJour = jour.getAttribute('data-date');
                if (horairesMaréeBasse[dateJour]) {
                    const spanHoraireMarée = document.createElement('span');
                    spanHoraireMarée.textContent = horairesMaréeBasse[dateJour];
                    spanHoraireMarée.classList.add('tide-hour');
                    jour.querySelector('.fc-scrollgrid-sync-inner').appendChild(spanHoraireMarée);
                }
            });
        }
window.onload = () => {
       function rgbToHex(rgb) {
    // Séparez les valeurs RGB en composantes individuelles
    const rgbArray = rgb.match(/\\d+/g);

    // Convertir les composantes en valeurs hexadécimales
    const hex = rgbArray.map(component => {
        let hexComponent = parseInt(component).toString(16); // Convertir en hexadécimal
        return hexComponent.length === 1 ? \"0\" + hexComponent : hexComponent; // Ajouter un zéro à gauche si nécessaire
    });

    // Concaténer les valeurs hexadécimales pour former la couleur hexadécimale complète
    return \"#\" + hex.join(\"\");
}

function darkenColor(rgb, factor) {
    const rgbArray = rgb.match(/\\d+/g).map(Number);
    const darkenedRgbArray = rgbArray.map(component => Math.max(0, component - factor));
    return `rgb(\${darkenedRgbArray.join(\", \")})`;
}

function applyColorChanges() {
    const eventInfos = document.querySelectorAll('.fc-timegrid-event .event-info');
    const eventElements = document.querySelectorAll('.fc-timegrid-event.fc-v-event.fc-event.fc-event-draggable.fc-event-resizable.fc-event-start.fc-event-end.fc-event-future');

    const quantities = []; // Tableau pour stocker les quantités et les places
    eventInfos.forEach(eventInfo => {
        const quantityCommanded = eventInfo.getAttribute('data-quantity-commanded');
        const totalPlace = eventInfo.getAttribute('data-total-place');
        console.log('quantityCommanded', quantityCommanded);
        console.log('totalPlace', totalPlace);

        // Ajouter les valeurs au tableau
        quantities.push({ quantityCommanded, totalPlace });
    });

    eventElements.forEach((eventElement, index) => {
        if (quantities[index]) {
            const { quantityCommanded, totalPlace } = quantities[index];
            if (quantityCommanded && totalPlace) {
                const currentColor = getComputedStyle(eventElement).backgroundColor;
                console.log('Couleur de fond actuelle (RGB):', currentColor);

                const ratio = quantityCommanded / totalPlace;
                if (ratio > 0.75) {
                    // Assombrir davantage
                    eventElement.style.backgroundColor = darkenColor(currentColor, 100);
                } else if (ratio > 0.5) {
                    // Assombrir un peu
                    eventElement.style.backgroundColor = darkenColor(currentColor, 50);
                }
            }
        } else {
            console.warn(`No quantity data available for eventElement at index \${index}`);
        }
    });
}

window.onload = applyColorChanges;



            calendar = new FullCalendar.Calendar(calendarElt, {
                   slotMinTime: '06:00', 
              eventContent: function (arg) {
                        let quantityCommanded = arg.event.extendedProps.quantityCommanded;
                        let totalPlace = arg.event.extendedProps.totalPlace;
                        let stock = arg.event.extendedProps.stock;
                        let staffs = arg.event.extendedProps.staffs;

                        // Vérifier si les valeurs sont définies
                        if (quantityCommanded === null || quantityCommanded === undefined) {
                            quantityCommanded = 0;
                        }
                        if (totalPlace === null || totalPlace === undefined) {
                            totalPlace = 0;
                        }
                        if (stock === null || stock === undefined) {
                            stock = 0;
                        }
                        if (staffs === null || staffs === undefined) {
                            staffs = \"Aucun staff\";
                        }

                        // Convertir en entiers
                        quantityCommanded = parseInt(quantityCommanded);
                       
                        stock = parseInt(stock);

                         // Calcul de totalPlace en ajoutant stock et quantityCommanded
                         totalPlace = stock + quantityCommanded;

                        // Créer le contenu HTML
                        let contentHtml = '<div class=\"event-info\" data-quantity-commanded=\"' + quantityCommanded + '\" data-total-place=\"' + totalPlace + '\" data-stock=\"' + stock + '\" data-staffs=\"' + staffs + '\">';
                        //contentHtml += '<div class=\"event-title\">' + arg.event.title + '</div>';
                     //   contentHtml += '<div class=\"event-stock\">Stock: ' + stock + '</div>';
                     contentHtml += '<div class =\"flex-container\">';
                        contentHtml += '<div class=\"event-quantity\">' + quantityCommanded  + ' / ' + '</div>';
                        contentHtml += '<div class=\"event-total\">'  + totalPlace + '</div>';
                        contentHtml += '</div>';
                        contentHtml += '<div class=\"event-staffs\">' + staffs + '</div>';
                        contentHtml += '</div>';

                        return { html: contentHtml };
                    },

   
                  initialView: 'timeGridWeek',
                views: {
                            timeGridWeek: {
                        type: 'timeGrid',
                        duration: { days: 7 }
                    },
                     timeGridThreeDay: {
                        type: 'timeGrid',
                        duration: { days: 3 }
                    },
                    timeGridOneDay: {
                            type: 'timeGrid',
                            duration: { days: 1 }
                        },
                },
                locale: 'fr',
                timeZone: 'Europe/Paris',
                headerToolbar: {
                    start: 'prev,next today',
                    center: 'title',
                    end: 'dayGridMonth,timeGridWeek,timeGridThreeDay,timeGridOneDay'
                },
                buttonText: {
                    today: 'Aujourd\\'hui',
                   timeGridOneDay: '1 jour', 
                   timeGridThreeDay: '3 jours',
                     timeGridWeek: '7 jours', 
                       month: 'Mois',  
                },
                events: {{ data|raw }},
                editable: true,
                eventResizableFromStart: true,
                eventClick: function(e) {
                    let id = encodeURIComponent(e.event.id);
                    let url = \"https://jereservemonactivite.fr/admin/agendadetail/\" + id;
                    window.location.href = url;
                },
                dateClick: function(info) {
                    let clickedDate = moment(info.date).format('YYYY-MM-DD HH:mm');
                    console.log('Clicked date:', clickedDate);
                    document.cookie = `clickedDate=\${encodeURIComponent(clickedDate)}; path=/; SameSite=None; Secure`;
                    let baseUrl = 'https://jereservemonactivite.fr/admin/';
                    let path = 'createCalendarChoose';
                    let url = baseUrl + encodeURIComponent(path);
                    window.location.href = url;
                }



            });



   


                 
   




            calendar.render();


                    ajouterHorairesMaréeBasse();
                            // Appeler la fonction applyColorChanges() après avoir ajouté les attributs de données
            applyColorChanges();
           

        };
       
    </script>
{% endblock %}", "admin/admin_agenda/index.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_agenda\\index.html.twig");
    }
}
