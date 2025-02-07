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

/* agenda/agenda.html.twig */
class __TwigTemplate_618066dfe92e8710128b824b11a5e6f1 extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "agenda/agenda.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Agenda!";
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
        yield "    <h1>Calendrier des séances ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["categoryTitle"] ?? null), "html", null, true);
        yield "</h1>

    <div class=\"calendaraccueil\">
        <img class=\"imgsite\" src=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/images/" . (($_v0 = ($context["image"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["image"] ?? null) : null))), "html", null, true);
        yield "\" alt=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["categoryTitle"] ?? null), "html", null, true);
        yield " Baie de Somme\">
        <div class=\"milieu\">
            <p class=\"milieu\">Prix par personne/ 60€</p>
            <p class=\"milieu\">48€ pour les moins de 25 ans</p>
            <p class=\"milieu\">À partir de 11 ans et 1,40 m</p>
        </div>
    </div>
    <p class=\"milieu\">Cliquez sur la séance où vous souhaitez réserver.</p>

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

    // line 32
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 33
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "

    <script>
        document.addEventListener(\"DOMContentLoaded\", function() {
            let calendarElt = document.getElementById('calendrier');
            let calendar;
            let eventsData = ";
        // line 39
        yield json_encode(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "events", [], "any", false, false, false, 39));
        yield ";
            let visibleStatus = ";
        // line 40
        yield ((($context["visible"] ?? null)) ? ("true") : ("false"));
        yield ";

            console.log('Initial visibility status:', visibleStatus);
            console.log('Initial events data:', eventsData);

            if (visibleStatus) {
                calendarElt.style.display = 'block';

                let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");

                function updateCalendarDuration() {
                    if (calendar && mediaQuery.matches) {
                        console.log('Switching to 3-day view');
                        calendar.changeView('timeGridThreeDay');
                    } else if (calendar) {
                        console.log('Switching to weekly view');
                        calendar.changeView('timeGridWeek');
                    }
                }

                window.onload = () => {
                    // Filter events based on visibility
                    let filteredEvents = eventsData.filter(event => {
                        console.log('Event visibility:', event.visible, 'Title:', event.title);
                        return event.visible;
                    });

                    console.log('Filtered events:', filteredEvents);

                    calendar = new FullCalendar.Calendar(calendarElt, {
                        slotMinTime: '06:00',
                        events: filteredEvents,
                        eventContent: function (arg) {
                            let stockg = arg.event.extendedProps.stock;
                            let visible = arg.event.extendedProps.visible;

                            console.log('Event visibility:', visible);

                            if (stockg === null || stockg === undefined || isNaN(stockg)) {
                                stockg = 0;
                            }

                            let stock = parseInt(stockg, 10);
                            let stockHtml = '<div class=\"event-stock\">Il reste : ' + stock + ' places</div>';
                            let titleStyle = 'font-weight: bold; text-align:left; font-size: 20px;';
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
        return "agenda/agenda.html.twig";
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
        return array (  130 => 40,  126 => 39,  116 => 33,  109 => 32,  82 => 11,  75 => 8,  73 => 7,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "agenda/agenda.html.twig", "/var/www/symfony/templates/agenda/agenda.html.twig");
    }
}
