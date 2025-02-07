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
class __TwigTemplate_a26fc9f96b43c37bd71b7639912f9550 extends Template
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
        .fc-timegrid-event {
            /* Transition pour une modification fluide */
            transition: background-color 0.3s;
        }
     
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 21
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 22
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
        // line 44
        echo (isset($context["horairesMaréeBasse"]) || array_key_exists("horairesMaréeBasse", $context) ? $context["horairesMaréeBasse"] : (function () { throw new RuntimeError('Variable "horairesMaréeBasse" does not exist.', 44, $this->source); })());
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
        const rgbArray = rgb.match(/\\d+/g);
        const hex = rgbArray.map(component => {
            let hexComponent = parseInt(component).toString(16);
            return hexComponent.length === 1 ? \"0\" + hexComponent : hexComponent;
        });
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

        const quantities = [];
        eventInfos.forEach(eventInfo => {
            const quantityCommanded = eventInfo.getAttribute('data-quantity-commanded');
            const totalPlace = eventInfo.getAttribute('data-total-place');
            console.log('quantityCommanded', quantityCommanded);
            console.log('totalPlace', totalPlace);
           

            quantities.push({ quantityCommanded, totalPlace });
        });

        eventElements.forEach((eventElement, index) => {
            if (quantities[index]) {
                const { quantityCommanded, totalPlace } = quantities[index];
                if (quantityCommanded && totalPlace) {
                    const currentColor = getComputedStyle(eventElement).backgroundColor;
                    console.log('Couleur de fond actuelle (RGB):', currentColor);

                    const ratio = quantityCommanded / totalPlace;
                    console.log(`Event \${index + 1}: Ratio = \${ratio}`);
                    if (ratio > 0.75) {
                        eventElement.style.backgroundColor = darkenColor(currentColor, 100);
                    } else if (ratio > 0.5) {
                        eventElement.style.backgroundColor = darkenColor(currentColor, 50);
                    }
                }
            }
        });
    }

    calendar = new FullCalendar.Calendar(calendarElt, {
        slotMinTime: '06:00',
        eventContent: function (arg) {
            let quantityCommanded = arg.event.extendedProps.quantityCommanded;
            let totalPlace = arg.event.extendedProps.totalPlace;
            let stock = arg.event.extendedProps.stock;
            let staffs = arg.event.extendedProps.staffs;
            let annulation = arg.event.extendedProps.annulation;
            console.log('annulation', annulation);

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

            quantityCommanded = parseInt(quantityCommanded);
            stock = parseInt(stock);

           
            totalPlace = stock + quantityCommanded;

            let contentHtml = '<div class=\"event-info\" data-quantity-commanded=\"' + quantityCommanded + '\" data-total-place=\"' + totalPlace + '\" data-stock=\"' + stock + '\" data-staffs=\"' + staffs + '\">';
            contentHtml += '<div class =\"flex-container\">';
            contentHtml += '<div class=\"event-quantity\">' + quantityCommanded  + ' / ' + '</div>';
            contentHtml += '<div class=\"event-total\">'  + totalPlace + '</div>';
            contentHtml += '</div>';
            contentHtml += '<div class=\"event-staffs\">' + staffs + '</div>';
              if (annulation) {
                contentHtml += '<div class=\"event-annulation\" style=\"color: black; font-weight: 500;\">ANNULATION</div>';
            }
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
        // line 181
        echo (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 181, $this->source); })());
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
        },
        eventDidMount: function() {
            applyColorChanges();
        },
        eventsSet: function() {
            applyColorChanges();
        }
    });

    calendar.render();
    ajouterHorairesMaréeBasse();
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
        return array (  290 => 181,  150 => 44,  124 => 22,  114 => 21,  93 => 8,  91 => 7,  89 => 6,  79 => 5,  60 => 3,  37 => 1,);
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
        .fc-timegrid-event {
            /* Transition pour une modification fluide */
            transition: background-color 0.3s;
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
        const rgbArray = rgb.match(/\\d+/g);
        const hex = rgbArray.map(component => {
            let hexComponent = parseInt(component).toString(16);
            return hexComponent.length === 1 ? \"0\" + hexComponent : hexComponent;
        });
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

        const quantities = [];
        eventInfos.forEach(eventInfo => {
            const quantityCommanded = eventInfo.getAttribute('data-quantity-commanded');
            const totalPlace = eventInfo.getAttribute('data-total-place');
            console.log('quantityCommanded', quantityCommanded);
            console.log('totalPlace', totalPlace);
           

            quantities.push({ quantityCommanded, totalPlace });
        });

        eventElements.forEach((eventElement, index) => {
            if (quantities[index]) {
                const { quantityCommanded, totalPlace } = quantities[index];
                if (quantityCommanded && totalPlace) {
                    const currentColor = getComputedStyle(eventElement).backgroundColor;
                    console.log('Couleur de fond actuelle (RGB):', currentColor);

                    const ratio = quantityCommanded / totalPlace;
                    console.log(`Event \${index + 1}: Ratio = \${ratio}`);
                    if (ratio > 0.75) {
                        eventElement.style.backgroundColor = darkenColor(currentColor, 100);
                    } else if (ratio > 0.5) {
                        eventElement.style.backgroundColor = darkenColor(currentColor, 50);
                    }
                }
            }
        });
    }

    calendar = new FullCalendar.Calendar(calendarElt, {
        slotMinTime: '06:00',
        eventContent: function (arg) {
            let quantityCommanded = arg.event.extendedProps.quantityCommanded;
            let totalPlace = arg.event.extendedProps.totalPlace;
            let stock = arg.event.extendedProps.stock;
            let staffs = arg.event.extendedProps.staffs;
            let annulation = arg.event.extendedProps.annulation;
            console.log('annulation', annulation);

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

            quantityCommanded = parseInt(quantityCommanded);
            stock = parseInt(stock);

           
            totalPlace = stock + quantityCommanded;

            let contentHtml = '<div class=\"event-info\" data-quantity-commanded=\"' + quantityCommanded + '\" data-total-place=\"' + totalPlace + '\" data-stock=\"' + stock + '\" data-staffs=\"' + staffs + '\">';
            contentHtml += '<div class =\"flex-container\">';
            contentHtml += '<div class=\"event-quantity\">' + quantityCommanded  + ' / ' + '</div>';
            contentHtml += '<div class=\"event-total\">'  + totalPlace + '</div>';
            contentHtml += '</div>';
            contentHtml += '<div class=\"event-staffs\">' + staffs + '</div>';
              if (annulation) {
                contentHtml += '<div class=\"event-annulation\" style=\"color: black; font-weight: 500;\">ANNULATION</div>';
            }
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
        },
        eventDidMount: function() {
            applyColorChanges();
        },
        eventsSet: function() {
            applyColorChanges();
        }
    });

    calendar.render();
    ajouterHorairesMaréeBasse();
    applyColorChanges();
};
</script>
{% endblock %}
", "admin/admin_agenda/index.html.twig", "/var/www/symfony/templates/admin/admin_agenda/index.html.twig");
    }
}
