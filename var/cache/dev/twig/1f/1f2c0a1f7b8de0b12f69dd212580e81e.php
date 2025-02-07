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

/* admin/admin_category_setting/index.html.twig */
class __TwigTemplate_1677bf4b609178104cbe7bfc83b7ca1e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_category_setting/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/admin_category_setting/index.html.twig"));

        $this->parent = $this->loadTemplate("base.admin.html.twig", "admin/admin_category_setting/index.html.twig", 1);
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

        echo "CategorySetting index";
        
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
        echo "    <h1>CategorySetting </h1>

       <div class=\"onlydesktop\">
     <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
                <th class=\"colonnetableau\">Title</th>
                <th class=\"colonnetableau\">Prix</th>
                <th class=\"colonnetableau\">TextColor</th>
                <th class=\"colonnetableau\">BackGroundColor</th>
                <th class=\"colonnetableau\">action</th>
                <th class=\"colonnetableau\">action</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 21
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["category_settings"]) || array_key_exists("category_settings", $context) ? $context["category_settings"] : (function () { throw new RuntimeError('Variable "category_settings" does not exist.', 21, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_setting"]) {
            // line 22
            echo "            <tr>
              <td class=\"colonnetableaux\">";
            // line 23
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "titleCategorySetting", [], "any", false, false, false, 23), "html", null, true);
            echo "</td>  
              <td class=\"colonnetableaux\">";
            // line 24
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["category_setting"], "price", [], "any", false, false, false, 24)), "html", null, true);
            echo "</td>
              <td class=\"colonnetableaux\" style=\"background-color: ";
            // line 25
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 25), "html", null, true);
            echo "\">";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 25), "html", null, true);
            echo "</td>
              <td class=\"colonnetableaux\" style=\"background-color: ";
            // line 26
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 26), "html", null, true);
            echo "\">";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 26), "html", null, true);
            echo "</td>

              <td class=\"colonnetableaux\">
                    <a href=\"";
            // line 29
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_show", ["id" => twig_get_attribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 29)]), "html", null, true);
            echo "\">show</a>
              </td>
              <td class=\"colonnetableaux\">
                    <a href=\"";
            // line 32
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_edit", ["id" => twig_get_attribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 32)]), "html", null, true);
            echo "\">modifier</a>
              </td>
            </tr>
        ";
            $context['_iterated'] = true;
        }
        if (!$context['_iterated']) {
            // line 36
            echo "            <tr>
                <td>Aucune correspondance trouvée</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_setting'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 40
        echo "        </tbody>
    </table>
</div>

   

<div class=\"onlymobil\">
        ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["category_settings"]) || array_key_exists("category_settings", $context) ? $context["category_settings"] : (function () { throw new RuntimeError('Variable "category_settings" does not exist.', 47, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_setting"]) {
            // line 48
            echo "               <p>";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "titleCategorySetting", [], "any", false, false, false, 48), "html", null, true);
            echo " </p>
               <p>";
            // line 49
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 49), "html", null, true);
            echo " </p>
               <p>";
            // line 50
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "textColor", [], "any", false, false, false, 50), "html", null, true);
            echo " </p>
               <p>";
            // line 51
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_setting"], "backGroundColor", [], "any", false, false, false, 51), "html", null, true);
            echo " </p>
               
                <p>
                  <a href=\"";
            // line 54
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_show", ["id" => twig_get_attribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 54)]), "html", null, true);
            echo "\">show</a>

                </p>
                <p>
                    <a href=\"";
            // line 58
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_edit", ["id" => twig_get_attribute($this->env, $this->source, $context["category_setting"], "id", [], "any", false, false, false, 58)]), "html", null, true);
            echo "\">modifier</a>

                </p>
       
      
            
             
               
              
           
        ";
            $context['_iterated'] = true;
        }
        if (!$context['_iterated']) {
            // line 69
            echo "           
                <p>Aucune Catégorie pour l'instant </p>
          
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_setting'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 73
        echo "        
   
  </div>
       <a href=\"";
        // line 76
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_category_setting_new");
        echo "\">Créer </a>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/admin_category_setting/index.html.twig";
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
        return array (  229 => 76,  224 => 73,  215 => 69,  199 => 58,  192 => 54,  186 => 51,  182 => 50,  178 => 49,  173 => 48,  168 => 47,  159 => 40,  150 => 36,  141 => 32,  135 => 29,  127 => 26,  121 => 25,  117 => 24,  113 => 23,  110 => 22,  105 => 21,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.admin.html.twig' %}

{% block title %}CategorySetting index{% endblock %}

{% block body %}
    <h1>CategorySetting </h1>

       <div class=\"onlydesktop\">
     <table class=\"tableau\">
        <thead class=\"tableau\">
            <tr>
                <th class=\"colonnetableau\">Title</th>
                <th class=\"colonnetableau\">Prix</th>
                <th class=\"colonnetableau\">TextColor</th>
                <th class=\"colonnetableau\">BackGroundColor</th>
                <th class=\"colonnetableau\">action</th>
                <th class=\"colonnetableau\">action</th>
            </tr>
        </thead>
        <tbody>
        {% for category_setting in category_settings %}
            <tr>
              <td class=\"colonnetableaux\">{{ category_setting.titleCategorySetting }}</td>  
              <td class=\"colonnetableaux\">{{ category_setting.price | amount }}</td>
              <td class=\"colonnetableaux\" style=\"background-color: {{ category_setting.textColor }}\">{{ category_setting.textColor }}</td>
              <td class=\"colonnetableaux\" style=\"background-color: {{ category_setting.backGroundColor }}\">{{ category_setting.backGroundColor }}</td>

              <td class=\"colonnetableaux\">
                    <a href=\"{{ path('app_admin_category_setting_show', {'id': category_setting.id}) }}\">show</a>
              </td>
              <td class=\"colonnetableaux\">
                    <a href=\"{{ path('app_admin_category_setting_edit', {'id': category_setting.id}) }}\">modifier</a>
              </td>
            </tr>
        {% else %}
            <tr>
                <td>Aucune correspondance trouvée</td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
</div>

   

<div class=\"onlymobil\">
        {% for category_setting in category_settings %}
               <p>{{ category_setting.titleCategorySetting }} </p>
               <p>{{ category_setting.textColor }} </p>
               <p>{{ category_setting.textColor }} </p>
               <p>{{ category_setting.backGroundColor }} </p>
               
                <p>
                  <a href=\"{{ path('app_admin_category_setting_show', {'id': category_setting.id}) }}\">show</a>

                </p>
                <p>
                    <a href=\"{{ path('app_admin_category_setting_edit', {'id': category_setting.id}) }}\">modifier</a>

                </p>
       
      
            
             
               
              
           
        {% else %}
           
                <p>Aucune Catégorie pour l'instant </p>
          
        {% endfor %}
        
   
  </div>
       <a href=\"{{ path('app_admin_category_setting_new') }}\">Créer </a>
{% endblock %}
", "admin/admin_category_setting/index.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\admin_category_setting\\index.html.twig");
    }
}
