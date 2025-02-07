<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/admin_agenda/index.html.twig */
class __TwigTemplate_18106497c978b7745ad58f37885072fc extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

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

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_agenda/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "eoliacalendar!";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    ";
        // line 7
        yield "    ";
        // line 8
        yield "
    <div id=\"calendrier\"> </div>
      <a class=\"fc-timegrid-event fc-v-event fc-event fc-event-draggable fc-event-resizable fc-event-start fc-event-end fc-event-future\"></a>

    <style>
        .fc-timegrid-event {
            /* Transition pour une modification fluide */
            transition: background-color 0.3s;
        }
     
    </style>
";
        yield from [];
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 22
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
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
        yield ($context["horairesMaréeBasse"] ?? null);
        yield ";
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
        yield ($context["data"] ?? null);
        yield ",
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
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/admin_agenda/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  264 => 181,  124 => 44,  98 => 22,  91 => 21,  75 => 8,  73 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "admin/admin_agenda/index.html.twig", "/var/www/symfony/templates/admin/admin_agenda/index.html.twig");
    }
}
