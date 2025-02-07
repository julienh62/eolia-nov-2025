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

/* agenda/index.html.twig */
class __TwigTemplate_696027ab338ef4c11dd3b52d80357a06 extends Template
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
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->loadTemplate("base.html.twig", "agenda/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Hello AgendaController!";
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
        yield "    <h1>Calendrier de toutes les séances </h1>
    <div id=\"calendrier\" style=\"display:none;\"> </div>

    <style>
        #calendrier {
            min-height: 135em;
        }
        .fc-event-main {
            text-align: left;
        }
    </style>
";
        yield from [];
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 20
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "

    <script>
        document.addEventListener(\"DOMContentLoaded\", function() {
            let calendarElt = document.getElementById('calendrier');
            let calendar;
            let eventsData = ";
        // line 26
        yield ($context["data"] ?? null);
        yield ";
            let visibleStatus = ";
        // line 27
        yield ((($context["visible"] ?? null)) ? ("true") : ("false"));
        yield ";

            console.log('Initial visibility status:', visibleStatus); // Debug visibility status
            console.log('Initial events data:', eventsData); // Debug events data

            if (visibleStatus) {
                calendarElt.style.display = 'block';

                let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");

                function updateCalendarDuration() {
                    if (calendar && mediaQuery.matches) {
                        calendar.changeView('timeGridThreeDay');
                    } else if (calendar) {
                        calendar.changeView('timeGridWeek');
                    }
                }

                window.onload = () => {
                    // Filter events based on visibility
                    let filteredEvents = eventsData.filter(event => event.visible);
                    console.log('Filtered events:', filteredEvents); // Debug filtered events

                    calendar = new FullCalendar.Calendar(calendarElt, {
                        slotMinTime: '06:00',
                        eventContent: function (arg) {
                            let stockg = arg.event.extendedProps.stock;
                            let visible = arg.event.extendedProps.visible;

                            console.log('Event visibility:', visible); // Debug individual event visibility

                            if (stockg === null || stockg === undefined || isNaN(stockg)) {
                                stockg = 0;
                            }

                            let stock = parseInt(stockg, 10);

                            let quantityCommandedg = arg.event.extendedProps.quantityCommanded;

                            if (quantityCommandedg === null || quantityCommandedg === undefined || isNaN(quantityCommandedg)) {
                                quantityCommandedg = 0;
                            }

                            let quantityCommanded = parseInt(quantityCommandedg, 10);

                            let stockHtml = '<div class=\"event-stock\"> Il reste : ' + stock + ' places</div>';

                            let titleStyle = 'font-weight: bold; font-size: 20px; text-align:left;';

                            return {
                                html: '<div style=\"' + titleStyle + '\">' + arg.event.title + '</div>' + stockHtml
                            };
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
                        events: filteredEvents,
                    });

                    calendar.on('eventClick', (e) => {
                        let encodedId = encodeURIComponent(e.event.id);
                        let url = \"https://jereservemonactivite.fr/activitieshow/\" + encodedId;
                        window.location.href = url;
                    });

                    calendar.render();
                    updateCalendarDuration();
                };

                mediaQuery.addEventListener('change', () => {
                    updateCalendarDuration();
                });
            } else {
                console.error('Calendar element not visible!');
            }
        });
    </script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "agenda/index.html.twig";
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
        return array (  108 => 27,  104 => 26,  94 => 20,  87 => 19,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "agenda/index.html.twig", "/var/www/symfony/templates/agenda/index.html.twig");
    }
}
