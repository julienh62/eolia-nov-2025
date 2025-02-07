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

/* admin/category_color_setting/index.html.twig */
class __TwigTemplate_1325b6b08c06100e782dd9bb6fa293da extends Template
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
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/category_color_setting/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/category_color_setting/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "admin/category_color_setting/index.html.twig", 1);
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

        echo "CategoryColorSetting index";
        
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
        echo "    <h1>CategoryColorSetting index</h1>

    <div class=\"onlydesktop\">

        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                    <th>Id</th>
                    <th>Title</th>
                    <th>Prix</th>
                    <th>Picture</th>
                    <th>TextColor</th>
                    <th>BackGroundColor</th>
                    <th>BorderColor</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["category_color_settings"]) || array_key_exists("category_color_settings", $context) ? $context["category_color_settings"] : (function () { throw new RuntimeError('Variable "category_color_settings" does not exist.', 24, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_color_setting"]) {
            // line 25
            echo "                <tr>
                    <td>";
            // line 26
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "id", [], "any", false, false, false, 26), "html", null, true);
            echo "</td>
                    <td>";
            // line 27
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "title", [], "any", false, false, false, 27), "html", null, true);
            echo "<td>
                    <td>";
            // line 28
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "price", [], "any", false, false, false, 28)), "html", null, true);
            echo "</td>
                    <td>";
            // line 29
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "picture", [], "any", false, false, false, 29), "html", null, true);
            echo "<td>
                    <td>";
            // line 30
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "textColor", [], "any", false, false, false, 30), "html", null, true);
            echo "</td>
                    <td>";
            // line 31
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "backGroundColor", [], "any", false, false, false, 31), "html", null, true);
            echo "</td>
                    <td>";
            // line 32
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "borderColor", [], "any", false, false, false, 32), "html", null, true);
            echo "</td>
                    <td>
                        <a href=\"";
            // line 34
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_category_color_setting_show", ["id" => twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "id", [], "any", false, false, false, 34)]), "html", null, true);
            echo "\">show</a>
                        <a href=\"";
            // line 35
            echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_category_color_setting_edit", ["id" => twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "id", [], "any", false, false, false, 35)]), "html", null, true);
            echo "\">edit</a>
                    </td>
                </tr>
                ";
            $context['_iterated'] = true;
        }
        if (!$context['_iterated']) {
            // line 39
            echo "                  <tr>
                    <td colspan=\"6\">no records found</td>
                  </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_color_setting'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 43
        echo "            </tbody>
        </table>
    </div>
    <div class=\"onlymobil\">
      ";
        // line 47
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["category_color_settings"]) || array_key_exists("category_color_settings", $context) ? $context["category_color_settings"] : (function () { throw new RuntimeError('Variable "category_color_settings" does not exist.', 47, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["category_color_setting"]) {
            // line 48
            echo "          <h3>Id</h3>
            <p>";
            // line 49
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "id", [], "any", false, false, false, 49), "html", null, true);
            echo "</p>

            <h3> titre <</h3>
            <p>";
            // line 52
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "title", [], "any", false, false, false, 52), "html", null, true);
            echo "<</p>

            <h3>Prix</h3>
            <p>";
            // line 55
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "price", [], "any", false, false, false, 55)), "html", null, true);
            echo "</p>

            <h3>Image</h3>
            <p>";
            // line 58
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "picture", [], "any", false, false, false, 58), "html", null, true);
            echo "</p>

            <h3>textColor <</h3>
            <p>";
            // line 61
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "textColor", [], "any", false, false, false, 61), "html", null, true);
            echo "<</p>

            <h3>Couleur de fond</h3>
            <p>";
            // line 64
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "backGroundColor", [], "any", false, false, false, 64), "html", null, true);
            echo "</p>

            <h3>couleur de bordure</h3>
            <p>";
            // line 67
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category_color_setting"], "borderColor", [], "any", false, false, false, 67), "html", null, true);
            echo "</p>

     



            <hr>



        ";
            $context['_iterated'] = true;
        }
        if (!$context['_iterated']) {
            // line 78
            echo "
            <p>Aucune correspondance trouvée</p>
     
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category_color_setting'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 82
        echo "
          </div>




    <a href=\"";
        // line 88
        echo $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_category_color_setting_new");
        echo "\">Create new</a>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "admin/category_color_setting/index.html.twig";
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
        return array (  250 => 88,  242 => 82,  233 => 78,  217 => 67,  211 => 64,  205 => 61,  199 => 58,  193 => 55,  187 => 52,  181 => 49,  178 => 48,  173 => 47,  167 => 43,  158 => 39,  149 => 35,  145 => 34,  140 => 32,  136 => 31,  132 => 30,  128 => 29,  124 => 28,  120 => 27,  116 => 26,  113 => 25,  108 => 24,  88 => 6,  78 => 5,  59 => 3,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}CategoryColorSetting index{% endblock %}

{% block body %}
    <h1>CategoryColorSetting index</h1>

    <div class=\"onlydesktop\">

        <table class=\"tableau\">
            <thead class=\"tableau\">
                <tr>
                    <th>Id</th>
                    <th>Title</th>
                    <th>Prix</th>
                    <th>Picture</th>
                    <th>TextColor</th>
                    <th>BackGroundColor</th>
                    <th>BorderColor</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>
            {% for category_color_setting in category_color_settings %}
                <tr>
                    <td>{{ category_color_setting.id }}</td>
                    <td>{{ category_color_setting.title }}<td>
                    <td>{{ category_color_setting.price | amount }}</td>
                    <td>{{ category_color_setting.picture }}<td>
                    <td>{{ category_color_setting.textColor }}</td>
                    <td>{{ category_color_setting.backGroundColor }}</td>
                    <td>{{ category_color_setting.borderColor }}</td>
                    <td>
                        <a href=\"{{ path('app_category_color_setting_show', {'id': category_color_setting.id}) }}\">show</a>
                        <a href=\"{{ path('app_category_color_setting_edit', {'id': category_color_setting.id}) }}\">edit</a>
                    </td>
                </tr>
                {% else %}
                  <tr>
                    <td colspan=\"6\">no records found</td>
                  </tr>
                {% endfor %}
            </tbody>
        </table>
    </div>
    <div class=\"onlymobil\">
      {% for category_color_setting in category_color_settings %}
          <h3>Id</h3>
            <p>{{ category_color_setting.id }}</p>

            <h3> titre <</h3>
            <p>{{ category_color_setting.title }}<</p>

            <h3>Prix</h3>
            <p>{{ category_color_setting.price | amount }}</p>

            <h3>Image</h3>
            <p>{{ category_color_setting.picture }}</p>

            <h3>textColor <</h3>
            <p>{{ category_color_setting.textColor }}<</p>

            <h3>Couleur de fond</h3>
            <p>{{ category_color_setting.backGroundColor }}</p>

            <h3>couleur de bordure</h3>
            <p>{{ category_color_setting.borderColor }}</p>

     



            <hr>



        {% else %}

            <p>Aucune correspondance trouvée</p>
     
        {% endfor %}

          </div>




    <a href=\"{{ path('app_category_color_setting_new') }}\">Create new</a>
{% endblock %}
", "admin/category_color_setting/index.html.twig", "C:\\wamp64\\www\\symfony\\eolia-5.4\\templates\\admin\\category_color_setting\\index.html.twig");
    }
}
