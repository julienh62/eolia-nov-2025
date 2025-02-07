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

/* calendarmain/index.html.twig */
class __TwigTemplate_83fffdd38cb55d517b8d3fb11bd648e3 extends Template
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
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "calendarmain/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "calendarmain/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "calendarmain/index.html.twig", 1);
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

        // line 8
        echo "<h1>Calendrier de toutes les séances </h1>
<div class=\"calendaraccueil\"> 
<img src=\"";
        // line 10
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/uploads/charbabyaccueil.jpg"), "html", null, true);
        echo "\" alt=\"char à voile Baie de Somme\">
<img src=\"";
        // line 11
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/uploads/miniature-cata-accueil1.jpg"), "html", null, true);
        echo "\" alt=\"char à voile Baie de Somme\">
<img src=\"";
        // line 12
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/uploads/groupe-cha-mini-1.jpg"), "html", null, true);
        echo "\" alt=\"char à voile Baie de Somme\">

<p class=\"milieu\" >Cliquez sur la séance où vous souhaitez réserver. </p>
</div>
<!--<div id=\"search\">
    <form action='";
        // line 17
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("filter");
        echo "' method=\"get\">

      <div id=\"formsearch\">
         <div>
            <label for=\"valeurMin\">Nombre de place recherché minimum:</label>
            <input type=\"number\" id=\"min-price\" name=\"min\" min=\"0\" value=\"1\" max=\"100\" step=\"1\">


            <label for=\"calendar-select\">Choisis une activité:</label>
            <select name=\"calendars\" id=\"calendar-select\">
                  <option value=\"\" selected>Toutes les activités</option>
                  ";
        // line 31
        echo "            </select>

         </div>
         <div>
  
              <label for=\"begin\">Date début recherche</label>
              <input type=\"datetime-local\" id=\"begin\" name=\"begin\" value=\"";
        // line 37
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, "now", "Y-m-d\\TH:i"), "html", null, true);
        echo "\">


         </div>


         <div>
            <label for=\"end\">Date fin de recherche</label>
            ";
        // line 45
        $context["nextDay"] = twig_date_modify_filter($this->env, "now", "+15 day");
        // line 46
        echo "            <input type=\"datetime-local\" id=\"end\" name=\"end\" value=\"";
        echo twig_escape_filter($this->env, twig_date_format_filter($this->env, (isset($context["nextDay"]) || array_key_exists("nextDay", $context) ? $context["nextDay"] : (function () { throw new RuntimeError('Variable "nextDay" does not exist.', 46, $this->source); })()), "Y-m-d\\TH:i"), "html", null, true);
        echo "\">

         </div>
         <div>
            <button class =\"button\" type=\"submit\">Valider</button>
         </div>
      
        <br>
      </div>
    </form>
</div> -->
<div id=\"calendrier\"> </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 60
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 61
        echo "    ";
        $this->displayParentBlock("javascripts", $context, $blocks);
        echo "

    
   


    <script>
        let calendarElt = document.querySelector(\"#calendrier\");

        let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");
        let calendar;

        function updateCalendarDuration() {
          if (mediaQuery.matches) {
          //  console.log(\"CategoryColorSetting calendar duration to 3 days\");
            calendar.changeView('timeGridThreeDay');
          } else {
          //  console.log(\"CategoryColorSetting calendar duration to 7 days\");
            calendar.changeView('timeGridWeek');
          }
        }

        window.onload = () => {
          calendar = new FullCalendar.Calendar(calendarElt, {

            eventContent: function (arg) {
              let stock = arg.event.extendedProps.stock;
              // let fullName = arg.event.extendedProps.staff;
              let quantitecommande = arg.event.extendedProps.quantityCommanded;
              let stockHtml = '<div class=\"event-stock\"> ' + 'Il reste : '  + stock + ' places' + '</div>'; 
             //   let fullNameHtml = '<div class=\"event-q\"> ' + ' staff :'+ fullName + '</div>';
             // let quantitecommandeHtml = '<div class=\"event-q\"> ' + 'place déja prise :'+ quantitecommande + '</div>';
             //  let idHtml = '<div class=\"event-stock\"> ' + arg.event.id + '</div>';

              return {
                html:  arg.event.title + stockHtml 
              //html: stockHtml + quantitecommandeHtml + arg.event.title + idHtml 
              };

            },

            initialView: 'timeGridWeek',
            views: {
              timeGridThreeDay: {
                type: 'timeGrid',
                duration: { days: 3 }
              },
              timeGridWeek: {
                type: 'timeGrid',
                duration: { days: 7 }
              }
            },
            locale: 'fr',
            timeZone: 'Europe/Paris',
            headerToolbar: {
              start: 'prev,next today',
              center: 'title',
              end: 'dayGridMonth,timeGridThreeDay,timeGridWeek'
            },
            buttonText: {
              today: 'Aujourd\\'hui',
              month: 'Mois',
              timeGridThreeDay: '3 jours',
              timeGridWeek: '7 jours'
            },
            events: ";
        // line 126
        echo (isset($context["data"]) || array_key_exists("data", $context) ? $context["data"] : (function () { throw new RuntimeError('Variable "data" does not exist.', 126, $this->source); })());
        echo ",
          });

          calendar.on('eventClick', (e) => {
            let donnees = {
              \"id\": e.event.id
            };
            let id = donnees.id;
           let url = \"https://jereservemonactivite.fr/calendar/\" + id;
             window.location.href = url;
          });

          calendar.render();
          updateCalendarDuration(); // Appel initial pour mettre à jour la durée du calendrier
        };

        mediaQuery.addEventListener('change', () => {
         // console.log(\"Media query changed\");
          updateCalendarDuration();
        });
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
        return "calendarmain/index.html.twig";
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
        return array (  247 => 126,  178 => 61,  168 => 60,  144 => 46,  142 => 45,  131 => 37,  123 => 31,  109 => 17,  101 => 12,  97 => 11,  93 => 10,  89 => 8,  79 => 5,  60 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}eoliacalendar!{% endblock %}

{% block body %}
{#me donne kle json de data#}
{#{{dump(data)}}  #}
<h1>Calendrier de toutes les séances </h1>
<div class=\"calendaraccueil\"> 
<img src=\"{{ asset('assets/uploads/charbabyaccueil.jpg')}}\" alt=\"char à voile Baie de Somme\">
<img src=\"{{ asset('assets/uploads/miniature-cata-accueil1.jpg')}}\" alt=\"char à voile Baie de Somme\">
<img src=\"{{ asset('assets/uploads/groupe-cha-mini-1.jpg')}}\" alt=\"char à voile Baie de Somme\">

<p class=\"milieu\" >Cliquez sur la séance où vous souhaitez réserver. </p>
</div>
<!--<div id=\"search\">
    <form action='{{ path('filter') }}' method=\"get\">

      <div id=\"formsearch\">
         <div>
            <label for=\"valeurMin\">Nombre de place recherché minimum:</label>
            <input type=\"number\" id=\"min-price\" name=\"min\" min=\"0\" value=\"1\" max=\"100\" step=\"1\">


            <label for=\"calendar-select\">Choisis une activité:</label>
            <select name=\"calendars\" id=\"calendar-select\">
                  <option value=\"\" selected>Toutes les activités</option>
                  {#   {% for calendar in calendars %}
                   <option value=\"{{ calendar.category }}\">{{ calendar.category }}</option>
                     {% endfor %}   #}
            </select>

         </div>
         <div>
  
              <label for=\"begin\">Date début recherche</label>
              <input type=\"datetime-local\" id=\"begin\" name=\"begin\" value=\"{{ \"now\"|date(\"Y-m-d\\\\TH:i\") }}\">


         </div>


         <div>
            <label for=\"end\">Date fin de recherche</label>
            {% set nextDay = \"now\"|date_modify(\"+15 day\") %}
            <input type=\"datetime-local\" id=\"end\" name=\"end\" value=\"{{ nextDay|date(\"Y-m-d\\\\TH:i\") }}\">

         </div>
         <div>
            <button class =\"button\" type=\"submit\">Valider</button>
         </div>
      
        <br>
      </div>
    </form>
</div> -->
<div id=\"calendrier\"> </div>
{% endblock %}

{% block javascripts %}
    {{ parent() }}

    
   


    <script>
        let calendarElt = document.querySelector(\"#calendrier\");

        let mediaQuery = window.matchMedia(\"(max-width: 1000px)\");
        let calendar;

        function updateCalendarDuration() {
          if (mediaQuery.matches) {
          //  console.log(\"CategoryColorSetting calendar duration to 3 days\");
            calendar.changeView('timeGridThreeDay');
          } else {
          //  console.log(\"CategoryColorSetting calendar duration to 7 days\");
            calendar.changeView('timeGridWeek');
          }
        }

        window.onload = () => {
          calendar = new FullCalendar.Calendar(calendarElt, {

            eventContent: function (arg) {
              let stock = arg.event.extendedProps.stock;
              // let fullName = arg.event.extendedProps.staff;
              let quantitecommande = arg.event.extendedProps.quantityCommanded;
              let stockHtml = '<div class=\"event-stock\"> ' + 'Il reste : '  + stock + ' places' + '</div>'; 
             //   let fullNameHtml = '<div class=\"event-q\"> ' + ' staff :'+ fullName + '</div>';
             // let quantitecommandeHtml = '<div class=\"event-q\"> ' + 'place déja prise :'+ quantitecommande + '</div>';
             //  let idHtml = '<div class=\"event-stock\"> ' + arg.event.id + '</div>';

              return {
                html:  arg.event.title + stockHtml 
              //html: stockHtml + quantitecommandeHtml + arg.event.title + idHtml 
              };

            },

            initialView: 'timeGridWeek',
            views: {
              timeGridThreeDay: {
                type: 'timeGrid',
                duration: { days: 3 }
              },
              timeGridWeek: {
                type: 'timeGrid',
                duration: { days: 7 }
              }
            },
            locale: 'fr',
            timeZone: 'Europe/Paris',
            headerToolbar: {
              start: 'prev,next today',
              center: 'title',
              end: 'dayGridMonth,timeGridThreeDay,timeGridWeek'
            },
            buttonText: {
              today: 'Aujourd\\'hui',
              month: 'Mois',
              timeGridThreeDay: '3 jours',
              timeGridWeek: '7 jours'
            },
            events: {{ data|raw }},
          });

          calendar.on('eventClick', (e) => {
            let donnees = {
              \"id\": e.event.id
            };
            let id = donnees.id;
           let url = \"https://jereservemonactivite.fr/calendar/\" + id;
             window.location.href = url;
          });

          calendar.render();
          updateCalendarDuration(); // Appel initial pour mettre à jour la durée du calendrier
        };

        mediaQuery.addEventListener('change', () => {
         // console.log(\"Media query changed\");
          updateCalendarDuration();
        });
    </script>
{% endblock %}


", "calendarmain/index.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\calendarmain\\index.html.twig");
    }
}
