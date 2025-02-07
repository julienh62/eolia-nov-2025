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

/* admin/purchaseitem/update.html.twig */
class __TwigTemplate_c2c4c8386fa4aaf7dca1b13bec973d0c extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 2
        return "base.admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/purchaseitem/update.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/purchaseitem/update.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/purchaseitem/update.html.twig", 2);
        $this->parent->display($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 5
        echo " 
   <h1>Modifier la commande</h1>

    ";
        // line 8
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), 'form_start');
        echo "

    ";
        // line 11
        echo "    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css\" rel=\"stylesheet\">

    ";
        // line 14
        echo "
     ";
        // line 15
        if (array_key_exists("purchaseItem", $context)) {
            // line 16
            echo "       
        <ul>
         
            <li> Date Actuelle : ";
            // line 19
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["formatdate"]) || array_key_exists("formatdate", $context) ? $context["formatdate"] : (function () { throw new RuntimeError('Variable "formatdate" does not exist.', 19, $this->source); })()), "formatCustomDate", [twig_get_attribute($this->env, $this->source, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 19, $this->source); })()), "activity", [], "any", false, false, false, 19), "start", [], "any", false, false, false, 19)], "method", false, false, false, 19), "html", null, true);
            echo "</li>          
            <li> Activité;  ";
            // line 20
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, (isset($context["purchaseItem"]) || array_key_exists("purchaseItem", $context) ? $context["purchaseItem"] : (function () { throw new RuntimeError('Variable "purchaseItem" does not exist.', 20, $this->source); })()), "activityName", [], "any", false, false, false, 20), "html", null, true);
            echo "</li>

        </ul>
    ";
        }
        // line 24
        echo "    <div class=\"form-group\">
        <label for=\"new_date\">Nouvelle date :</label>
        ";
        // line 26
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), "new_date", [], "any", false, false, false, 26), 'widget', ["attr" => ["class" => "form-control select2"]]);
        echo "
    </div>

    ";
        // line 29
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), 'errors');
        echo "

    <div class=\"form-group\">
        ";
        // line 32
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "quantity", [], "any", false, false, false, 32), 'row');
        echo "
    </div>
    <div class=\"form-group\">
        ";
        // line 35
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 35, $this->source); })()), "activityPrice", [], "any", false, false, false, 35), 'row');
        echo "
    </div>

    <button class=\"btn btn-primary\">Update</button>
    ";
        // line 39
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 39, $this->source); })()), 'form_end');
        echo "

    ";
        // line 42
        echo "    <script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>

    ";
        // line 45
        echo "    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js\"></script>
    <script>
        // Activer Select2 pour le champ de la nouvelle date
        \$(document).ready(function() {
            \$('.select2').select2({
                // Options de configuration de Select2
            });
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
        return "admin/purchaseitem/update.html.twig";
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
        return array (  141 => 45,  137 => 42,  132 => 39,  125 => 35,  119 => 32,  113 => 29,  107 => 26,  103 => 24,  96 => 20,  92 => 19,  87 => 16,  85 => 15,  82 => 14,  78 => 11,  73 => 8,  68 => 5,  58 => 4,  35 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# templates/admin/purchaseitem/update.html.twig #}
{% extends 'base.admin.html.twig' %}

 {% block body %}
 
   <h1>Modifier la commande</h1>

    {{ form_start(form) }}

    {# Inclure les fichiers CSS de Select2 #}
    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css\" rel=\"stylesheet\">

    {# Afficher le champ de la nouvelle date avec Select2 #}

     {% if purchaseItem is defined %}
       
        <ul>
         
            <li> Date Actuelle : {{  formatdate.formatCustomDate(purchaseItem.activity.start)}}</li>          
            <li> Activité;  {{ purchaseItem.activityName  }}</li>

        </ul>
    {% endif %}
    <div class=\"form-group\">
        <label for=\"new_date\">Nouvelle date :</label>
        {{ form_widget(form.new_date, {'attr': {'class': 'form-control select2'}}) }}
    </div>

    {{ form_errors(form) }}

    <div class=\"form-group\">
        {{ form_row(form.quantity) }}
    </div>
    <div class=\"form-group\">
        {{ form_row(form.activityPrice) }}
    </div>

    <button class=\"btn btn-primary\">Update</button>
    {{ form_end(form) }}

    {# Inclure jQuery avant le script de Select2 #}
    <script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>

    {# Inclure les fichiers JavaScript de Select2 et initialiser Select2 #}
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js\"></script>
    <script>
        // Activer Select2 pour le champ de la nouvelle date
        \$(document).ready(function() {
            \$('.select2').select2({
                // Options de configuration de Select2
            });
        });
    </script>
{% endblock %}", "admin/purchaseitem/update.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\purchaseitem\\update.html.twig");
    }
}
