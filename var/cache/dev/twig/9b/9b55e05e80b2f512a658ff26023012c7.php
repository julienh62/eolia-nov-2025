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

/* purchase/paymentlien.html.twig */
class __TwigTemplate_219ea3ac66f677a59c7dacc91b3723bb extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "purchase/paymentlien.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "purchase/paymentlien.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "purchase/paymentlien.html.twig", 1);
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

        // line 4
        echo "    Paiement stripe
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 7
    public function block_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 8
        echo "    <h1>Payez votre acompte avec Stripe</h1>
 
  ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["purchaseDetails"]) || array_key_exists("purchaseDetails", $context) ? $context["purchaseDetails"] : (function () { throw new RuntimeError('Variable "purchaseDetails" does not exist.', 10, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["detail"]) {
            // line 11
            echo "    <p>Début de l'activité : ";
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["detail"], "start", [], "any", false, false, false, 11), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
    <p>Fin de l'activité: ";
            // line 12
            echo twig_escape_filter($this->env, twig_date_format_filter($this->env, twig_get_attribute($this->env, $this->source, $context["detail"], "end", [], "any", false, false, false, 12), "Y-m-d H:i:s"), "html", null, true);
            echo "</p>
    <p>Nom de l'activité :";
            // line 13
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["detail"], "activityName", [], "any", false, false, false, 13), "html", null, true);
            echo "</p>
    <p>Prix de l'activité: ";
            // line 14
            echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount(twig_get_attribute($this->env, $this->source, $context["detail"], "activityPrice", [], "any", false, false, false, 14)), "html", null, true);
            echo "</p>
    <p>Quantité: ";
            // line 15
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["detail"], "quantity", [], "any", false, false, false, 15), "html", null, true);
            echo "</p>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['detail'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        echo " 
     
    <div class=\"indicationpaiement\">
        <p>Numéro de carte bancaire test : 4242 4242 4242 4242</p>
        <p>Numéro à 3 chiffres et code postal</p>
    </div>

 <p> Vous allez payer la somme de :  ";
        // line 24
        echo twig_escape_filter($this->env, $this->extensions['App\Twig\AmountExtension']->amount((isset($context["paymentAmount"]) || array_key_exists("paymentAmount", $context) ? $context["paymentAmount"] : (function () { throw new RuntimeError('Variable "paymentAmount" does not exist.', 24, $this->source); })())), "html", null, true);
        echo " </p>
<form id=\"payment-form\">
    <div id=\"card-element\"></div>

    <!-- Champ pour le numéro d'échéance 
    <div class=\"form-group\">
        <label for=\"installment-number\">Numéro d'échéance :</label>
        <input type=\"number\" id=\"installment-number\" name=\"installment-number\" min=\"1\" required>
    </div>-->

    <button id=\"submit\" class=\"success\">
        <div class=\"spinner hidden\" id=\"spinner\"></div>
        <span id=\"button-text\">Payer avec Stripe</span>
    </button>
    <p id=\"card-error\" role=\"alert\"></p>
</form>




  
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 47
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 48
        echo "    ";
        $this->displayParentBlock("javascripts", $context, $blocks);
        echo "
    <script src=\"https://js.stripe.com/v3/\"></script>

    <script>
        const clientSecret = '";
        // line 52
        echo twig_escape_filter($this->env, (isset($context["clientSecret"]) || array_key_exists("clientSecret", $context) ? $context["clientSecret"] : (function () { throw new RuntimeError('Variable "clientSecret" does not exist.', 52, $this->source); })()), "html", null, true);
        echo "';
        const stripePublicKey = '";
        // line 53
        echo twig_escape_filter($this->env, (isset($context["stripePublicKey"]) || array_key_exists("stripePublicKey", $context) ? $context["stripePublicKey"] : (function () { throw new RuntimeError('Variable "stripePublicKey" does not exist.', 53, $this->source); })()), "html", null, true);
        echo "';
        const redirectAfterSuccesUrl = \"";
        // line 54
        echo twig_escape_filter($this->env, $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("purchase_payment_success", ["id" => (isset($context["purchaseId"]) || array_key_exists("purchaseId", $context) ? $context["purchaseId"] : (function () { throw new RuntimeError('Variable "purchaseId" does not exist.', 54, $this->source); })())]), "html", null, true);
        echo "\";
    </script>
    <script src=\"/assets/js/payment.js\"></script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "purchase/paymentlien.html.twig";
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
        return array (  191 => 54,  187 => 53,  183 => 52,  175 => 48,  165 => 47,  133 => 24,  124 => 17,  116 => 15,  112 => 14,  108 => 13,  104 => 12,  99 => 11,  95 => 10,  91 => 8,  81 => 7,  70 => 4,  60 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends \"base.html.twig\" %}

{% block title %}
    Paiement stripe
{% endblock %}

{% block body %}
    <h1>Payez votre acompte avec Stripe</h1>
 
  {% for detail in purchaseDetails %}
    <p>Début de l'activité : {{ detail.start|date('Y-m-d H:i:s') }}</p>
    <p>Fin de l'activité: {{ detail.end|date('Y-m-d H:i:s') }}</p>
    <p>Nom de l'activité :{{ detail.activityName }}</p>
    <p>Prix de l'activité: {{ detail.activityPrice | amount}}</p>
    <p>Quantité: {{ detail.quantity }}</p>
{% endfor %}
 
     
    <div class=\"indicationpaiement\">
        <p>Numéro de carte bancaire test : 4242 4242 4242 4242</p>
        <p>Numéro à 3 chiffres et code postal</p>
    </div>

 <p> Vous allez payer la somme de :  {{ paymentAmount | amount }} </p>
<form id=\"payment-form\">
    <div id=\"card-element\"></div>

    <!-- Champ pour le numéro d'échéance 
    <div class=\"form-group\">
        <label for=\"installment-number\">Numéro d'échéance :</label>
        <input type=\"number\" id=\"installment-number\" name=\"installment-number\" min=\"1\" required>
    </div>-->

    <button id=\"submit\" class=\"success\">
        <div class=\"spinner hidden\" id=\"spinner\"></div>
        <span id=\"button-text\">Payer avec Stripe</span>
    </button>
    <p id=\"card-error\" role=\"alert\"></p>
</form>




  
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <script src=\"https://js.stripe.com/v3/\"></script>

    <script>
        const clientSecret = '{{ clientSecret }}';
        const stripePublicKey = '{{ stripePublicKey }}';
        const redirectAfterSuccesUrl = \"{{ url('purchase_payment_success', {'id': purchaseId }) }}\";
    </script>
    <script src=\"/assets/js/payment.js\"></script>
{% endblock %}", "purchase/paymentlien.html.twig", "/var/www/symfony/templates/purchase/paymentlien.html.twig");
    }
}
