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

/* admin/admin_agenda/detail.html.twig */
class __TwigTemplate_5b9cb9be2194bf4934d988cb8f05cc15 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_agenda/detail.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_agenda/detail.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_agenda/detail.html.twig", 1);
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

        echo "Calendar";
        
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
        echo "    <h2>Type de créneau : ";
        echo twig_escape_filter($this->env, (isset($context["typeCalendar"]) || array_key_exists("typeCalendar", $context) ? $context["typeCalendar"] : (function () { throw new RuntimeError('Variable "typeCalendar" does not exist.', 6, $this->source); })()), "html", null, true);
        echo "</h2>
    ";
        // line 7
        if ((isset($context["activitie"]) || array_key_exists("activitie", $context) ? $context["activitie"] : (function () { throw new RuntimeError('Variable "activitie" does not exist.', 7, $this->source); })())) {
            // line 8
            echo "        <h1>Détail de la séance ";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 8, $this->source); })()), "title", [], "any", false, false, false, 8), "html", null, true);
            echo "</h1>
        <h2>";
            // line 9
            echo twig_escape_filter($this->env, (isset($context["formattedStartDate"]) || array_key_exists("formattedStartDate", $context) ? $context["formattedStartDate"] : (function () { throw new RuntimeError('Variable "formattedStartDate" does not exist.', 9, $this->source); })()), "html", null, true);
            echo "</h2>
        ";
            // line 10
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 10, $this->source); })()), "staffs", [], "any", false, false, false, 10));
            foreach ($context['_seq'] as $context["_key"] => $context["staff"]) {
                // line 11
                echo "            <h2> Staff: ";
                echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["staff"], "fullName", [], "any", false, false, false, 11), "html", null, true);
                echo " </h2>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['staff'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 13
            echo "        <h3>Disponibilité ";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 13, $this->source); })()), "stock", [], "any", false, false, false, 13), "html", null, true);
            echo "/";
            echo twig_escape_filter($this->env, (twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 13, $this->source); })()), "stock", [], "any", false, false, false, 13) + (isset($context["sommequantitecommande"]) || array_key_exists("sommequantitecommande", $context) ? $context["sommequantitecommande"] : (function () { throw new RuntimeError('Variable "sommequantitecommande" does not exist.', 13, $this->source); })())), "html", null, true);
            echo "</h3>

        <div class=\"show-detail\">
            ";
            // line 16
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable((isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 16, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 17
                echo "                ";
                if ( !(null === twig_get_attribute($this->env, $this->source, $context["item"], "image", [], "any", false, false, false, 17))) {
                    // line 18
                    echo "                    <img class=\"imgsite\" src=\"";
                    echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["item"], "image", [], "any", false, false, false, 18), "html", null, true);
                    echo "\" alt=\"Image de ";
                    echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 18, $this->source); })()), "title", [], "any", false, false, false, 18), "html", null, true);
                    echo "\">
                ";
                }
                // line 20
                echo "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 21
            echo "            <h2><a href=\"";
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_agenda_list_print", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 21, $this->source); })()), "id", [], "any", false, false, false, 21)]), "html", null, true);
            echo "\">Liste des utilisateurs à imprimer</a></h2>
        </div>

        <div class=\"table-container\">
            <table class=\"table\">
                <tbody>
                    <tr>
                        <th>Nom du client</th>
                        <th>Quantité commandée</th>
                        <th>Id client</th>
                        <th>Action</th>
                    </tr>
                    ";
            // line 33
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable((isset($context["clientTotals"]) || array_key_exists("clientTotals", $context) ? $context["clientTotals"] : (function () { throw new RuntimeError('Variable "clientTotals" does not exist.', 33, $this->source); })()));
            foreach ($context['_seq'] as $context["clientName"] => $context["totals"]) {
                // line 34
                echo "                        <tr>
                            <td>";
                // line 35
                echo twig_escape_filter($this->env, $context["clientName"], "html", null, true);
                echo "</td>
                            <td>";
                // line 36
                echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["totals"], "totalQuantity", [], "any", false, false, false, 36), "html", null, true);
                echo "</td>
                            <td>";
                // line 37
                echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 37), "html", null, true);
                echo "</td>
                            <td><a href=\"";
                // line 38
                echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("all_userid_show", ["id" => twig_get_attribute($this->env, $this->source, $context["totals"], "userId", [], "any", false, false, false, 38)]), "html", null, true);
                echo "\">Ouvrir les commandes du client</a></td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['clientName'], $context['totals'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 41
            echo "                    <tr>
                        <th>Total</th>
                        <td>";
            // line 43
            echo twig_escape_filter($this->env, (isset($context["sommequantitecommande"]) || array_key_exists("sommequantitecommande", $context) ? $context["sommequantitecommande"] : (function () { throw new RuntimeError('Variable "sommequantitecommande" does not exist.', 43, $this->source); })()), "html", null, true);
            echo "</td>
                    </tr>
                    <tr>
                        <th>Quantité restantes</th>
                        <td>";
            // line 47
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 47, $this->source); })()), "stock", [], "any", false, false, false, 47), "html", null, true);
            echo "</td>
                    </tr>
                    <tr>
                        <th>Titre</th>
                        <td>";
            // line 51
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 51, $this->source); })()), "title", [], "any", false, false, false, 51), "html", null, true);
            echo "</td>
                    </tr>
                    <tr>
                        <th>Date de début</th>
                        <td>";
            // line 55
            (((isset($context["formattedStartDate"]) || array_key_exists("formattedStartDate", $context) ? $context["formattedStartDate"] : (function () { throw new RuntimeError('Variable "formattedStartDate" does not exist.', 55, $this->source); })())) ? (print (twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["formattedStartDate"]) || array_key_exists("formattedStartDate", $context) ? $context["formattedStartDate"] : (function () { throw new RuntimeError('Variable "formattedStartDate" does not exist.', 55, $this->source); })())), "html", null, true))) : (print ("")));
            echo "</td>
                    </tr>
                    <tr>
                        <th>Date de fin</th>
                        <td>";
            // line 59
            (((isset($context["formattedEndDate"]) || array_key_exists("formattedEndDate", $context) ? $context["formattedEndDate"] : (function () { throw new RuntimeError('Variable "formattedEndDate" does not exist.', 59, $this->source); })())) ? (print (twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["formattedEndDate"]) || array_key_exists("formattedEndDate", $context) ? $context["formattedEndDate"] : (function () { throw new RuntimeError('Variable "formattedEndDate" does not exist.', 59, $this->source); })())), "html", null, true))) : (print ("")));
            echo "</td>
                    </tr>
                    <tr>
                        <th>Prix</th>
                        <td>";
            // line 63
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 63, $this->source); })()), "price", [], "any", false, false, false, 63)), "html", null, true);
            echo "</td>
                    </tr>
                    <tr>
                        <th>Id activité</th>
                        <td>";
            // line 67
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 67, $this->source); })()), "id", [], "any", false, false, false, 67), "html", null, true);
            echo "</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"action\">
            <a href=\"";
            // line 74
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_calendar_add_user", ["id" => (isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 74, $this->source); })())]), "html", null, true);
            echo "\">Ajouter un utilisateur</a>
        </div>

        <div class=\"action\">
            <a href=\"";
            // line 78
            echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
            echo "\">Retour au calendrier</a>
            <a href=\"";
            // line 79
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_activity_edit", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 79, $this->source); })()), "id", [], "any", false, false, false, 79)]), "html", null, true);
            echo "\">Modifier</a>
            ";
            // line 81
            echo "        </div>

    ";
        } else {
            // line 84
            echo "        <table class=\"table\">
            <tbody>
                <tr>
                    <th>Titre</th>
                    <td>";
            // line 88
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 88, $this->source); })()), "title", [], "any", false, false, false, 88), "html", null, true);
            echo "</td>
                </tr>
                <tr>
                    <th>Date de début</th>
                    <td>";
            // line 92
            (((isset($context["formattedStartDate"]) || array_key_exists("formattedStartDate", $context) ? $context["formattedStartDate"] : (function () { throw new RuntimeError('Variable "formattedStartDate" does not exist.', 92, $this->source); })())) ? (print (twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["formattedStartDate"]) || array_key_exists("formattedStartDate", $context) ? $context["formattedStartDate"] : (function () { throw new RuntimeError('Variable "formattedStartDate" does not exist.', 92, $this->source); })())), "html", null, true))) : (print ("")));
            echo "</td>
                </tr>
                <tr>
                    <th>Date de fin</th>
                    <td>";
            // line 96
            (((isset($context["formattedEndDate"]) || array_key_exists("formattedEndDate", $context) ? $context["formattedEndDate"] : (function () { throw new RuntimeError('Variable "formattedEndDate" does not exist.', 96, $this->source); })())) ? (print (twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["formattedEndDate"]) || array_key_exists("formattedEndDate", $context) ? $context["formattedEndDate"] : (function () { throw new RuntimeError('Variable "formattedEndDate" does not exist.', 96, $this->source); })())), "html", null, true))) : (print ("")));
            echo "</td>
                </tr>
            </tbody>
        </table>

        <div class=\"action\">
            <a href=\"";
            // line 102
            echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_agenda");
            echo "\">Retour au calendrier</a>
            <a href=\"";
            // line 103
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_staffschedule_edit", ["id" => twig_get_attribute($this->env, $this->source, (isset($context["calendar"]) || array_key_exists("calendar", $context) ? $context["calendar"] : (function () { throw new RuntimeError('Variable "calendar" does not exist.', 103, $this->source); })()), "id", [], "any", false, false, false, 103)]), "html", null, true);
            echo "\">Modifier staffSchedule</a>
        </div>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/admin_agenda/detail.html.twig";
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
        return array (  300 => 103,  296 => 102,  287 => 96,  280 => 92,  273 => 88,  267 => 84,  262 => 81,  258 => 79,  254 => 78,  247 => 74,  237 => 67,  230 => 63,  223 => 59,  216 => 55,  209 => 51,  202 => 47,  195 => 43,  191 => 41,  182 => 38,  178 => 37,  174 => 36,  170 => 35,  167 => 34,  163 => 33,  147 => 21,  141 => 20,  133 => 18,  130 => 17,  126 => 16,  117 => 13,  108 => 11,  104 => 10,  100 => 9,  95 => 8,  93 => 7,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}Calendar{% endblock %}

{% block body %}
    <h2>Type de créneau : {{ typeCalendar }}</h2>
    {% if activitie %}
        <h1>Détail de la séance {{ calendar.title }}</h1>
        <h2>{{ formattedStartDate }}</h2>
        {% for staff in calendar.staffs %}
            <h2> Staff: {{ staff.fullName }} </h2>
        {% endfor %}
        <h3>Disponibilité {{ calendar.stock }}/{{ calendar.stock + sommequantitecommande }}</h3>

        <div class=\"show-detail\">
            {% for item in image %}
                {% if item.image is not null %}
                    <img class=\"imgsite\" src=\"{{ item.image }}\" alt=\"Image de {{ calendar.title }}\">
                {% endif %}
            {% endfor %}
            <h2><a href=\"{{ path('admin_agenda_list_print', {'id': calendar.id}) }}\">Liste des utilisateurs à imprimer</a></h2>
        </div>

        <div class=\"table-container\">
            <table class=\"table\">
                <tbody>
                    <tr>
                        <th>Nom du client</th>
                        <th>Quantité commandée</th>
                        <th>Id client</th>
                        <th>Action</th>
                    </tr>
                    {% for clientName, totals in clientTotals %}
                        <tr>
                            <td>{{ clientName }}</td>
                            <td>{{ totals.totalQuantity }}</td>
                            <td>{{ totals.userId }}</td>
                            <td><a href=\"{{ path('all_userid_show', {'id': totals.userId}) }}\">Ouvrir les commandes du client</a></td>
                        </tr>
                    {% endfor %}
                    <tr>
                        <th>Total</th>
                        <td>{{ sommequantitecommande }}</td>
                    </tr>
                    <tr>
                        <th>Quantité restantes</th>
                        <td>{{ calendar.stock }}</td>
                    </tr>
                    <tr>
                        <th>Titre</th>
                        <td>{{ calendar.title }}</td>
                    </tr>
                    <tr>
                        <th>Date de début</th>
                        <td>{{ formattedStartDate ? formattedStartDate|trans : '' }}</td>
                    </tr>
                    <tr>
                        <th>Date de fin</th>
                        <td>{{ formattedEndDate ? formattedEndDate|trans : '' }}</td>
                    </tr>
                    <tr>
                        <th>Prix</th>
                        <td>{{ calendar.price | amount }}</td>
                    </tr>
                    <tr>
                        <th>Id activité</th>
                        <td>{{ calendar.id }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"action\">
            <a href=\"{{ path('admin_calendar_add_user', {'id': id}) }}\">Ajouter un utilisateur</a>
        </div>

        <div class=\"action\">
            <a href=\"{{ path('app_admin_agenda') }}\">Retour au calendrier</a>
            <a href=\"{{ path('admin_activity_edit', {'id': calendar.id}) }}\">Modifier</a>
            {#  {{ include('admin/calendar/_delete_form.html.twig') }}  \"} #}
        </div>

    {% else %}
        <table class=\"table\">
            <tbody>
                <tr>
                    <th>Titre</th>
                    <td>{{ calendar.title }}</td>
                </tr>
                <tr>
                    <th>Date de début</th>
                    <td>{{ formattedStartDate ? formattedStartDate|trans : '' }}</td>
                </tr>
                <tr>
                    <th>Date de fin</th>
                    <td>{{ formattedEndDate ? formattedEndDate|trans : '' }}</td>
                </tr>
            </tbody>
        </table>

        <div class=\"action\">
            <a href=\"{{ path('app_admin_agenda') }}\">Retour au calendrier</a>
            <a href=\"{{ path('admin_staffschedule_edit', {'id': calendar.id}) }}\">Modifier staffSchedule</a>
        </div>
    {% endif %}
{% endblock %}
", "admin/admin_agenda/detail.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_agenda\\detail.html.twig");
    }
}
