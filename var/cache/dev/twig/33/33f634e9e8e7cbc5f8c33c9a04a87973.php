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

/* contact/contact_form.html.twig */
class __TwigTemplate_1849ef357acad08b146792dd21383bc4 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "contact/contact_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "contact/contact_form.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "contact/contact_form.html.twig", 1);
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

        echo "Hello ContactController!";
        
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
        echo "
<div class=\"container\">
  ";
        // line 9
        echo "
";
        // line 10
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 10, $this->source); })()), 'form_start', ["attr" => ["id" => "demo-form"]]);
        echo "

 
 ";
        // line 13
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), "objetDuMessage", [], "any", false, false, false, 13), 'row');
        echo "
";
        // line 14
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), "name", [], "any", false, false, false, 14), 'row');
        echo "
";
        // line 15
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), "phone", [], "any", false, false, false, 15), 'row');
        echo "
<div style=\"display:none;\">
    ";
        // line 17
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 17, $this->source); })()), "website", [], "any", false, false, false, 17), 'label');
        echo "
    ";
        // line 18
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), "website", [], "any", false, false, false, 18), 'widget');
        echo "
</div>
";
        // line 20
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "email", [], "any", false, false, false, 20), 'row');
        echo "



 <div class=\"form-group\">
        ";
        // line 25
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "message", [], "any", false, false, false, 25), 'label');
        echo "
              ";
        // line 26
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), "message", [], "any", false, false, false, 26), 'widget', ["attr" => ["rows" => 10, "cols" => 100]]);
        echo "
        ";
        // line 27
        echo $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(twig_get_attribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 27, $this->source); })()), "message", [], "any", false, false, false, 27), 'errors');
        echo "


<div class=\"g-recaptcha\" data-sitekey=\"6LeAHCYqAAAAAJMDD6tSbC0EFLr8YtWXR40ADpdh\" data-callback=\"onSubmit\" data-action=\"submit\"></div>
    </div>





";
        // line 37
        echo         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 37, $this->source); })()), 'form_end');
        echo "

</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    // line 42
    public function block_javascripts($context, array $blocks = [])
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 43
        $this->displayParentBlock("javascripts", $context, $blocks);
        echo "
  <script>
   function onSubmit(token) {
     if (token) {
       // Le ReCaptcha est validé, soumettre le formulaire
       console.log(\"ReCaptcha validé. Envoi du formulaire...\");
       document.getElementById(\"demo-form\").submit();
     } else {
       // Le ReCaptcha n'est pas validé, afficher un message d'erreur
       console.log(\"ReCaptcha non validé. Affichage du message d'erreur.\");
       var errorMessage = document.createElement('p');
       errorMessage.textContent = \"Veuillez cocher la case 'Je ne suis pas un robot' pour vérifier que vous n'êtes pas un robot.\";
       errorMessage.style.color = 'red';
       document.getElementById(\"demo-form\").appendChild(errorMessage);
     }
   }

   // Empêcher la soumission du formulaire si le ReCaptcha n'est pas validé
   document.getElementById(\"contact_envoyer\").addEventListener(\"click\", function(event) {
     var token = grecaptcha.getResponse();
     if (!token) {
       // Le ReCaptcha n'est pas validé, annuler la soumission du formulaire
       console.log(\"Le ReCaptcha n'est pas validé. Le formulaire ne sera pas soumis.\");
       event.preventDefault(); // Annuler l'événement de soumission du formulaire
     }
   });
</script>
 <script src=\"https://www.google.com/recaptcha/api.js\">defer</script> 
<head>
  <script src=\"https://www.google.com/recaptcha/enterprise.js?render=6LczGyYqAAAAAOBntKsKmHKwcrsXZXObVn-vBIX-\">defer</script>
  <!-- Your code -->
</head>

 ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "contact/contact_form.html.twig";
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
        return array (  177 => 43,  167 => 42,  153 => 37,  140 => 27,  136 => 26,  132 => 25,  124 => 20,  119 => 18,  115 => 17,  110 => 15,  106 => 14,  102 => 13,  96 => 10,  93 => 9,  89 => 6,  79 => 5,  60 => 3,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Hello ContactController!{% endblock %}

{% block body %}

<div class=\"container\">
  {# templates/contact/contact_form.html.twig #}

{{ form_start(form, { 'attr': {'id': 'demo-form'} }) }}

 
 {{ form_row(form.objetDuMessage ) }}
{{ form_row(form.name ) }}
{{ form_row(form.phone) }}
<div style=\"display:none;\">
    {{ form_label(form.website) }}
    {{ form_widget(form.website) }}
</div>
{{ form_row(form.email) }}



 <div class=\"form-group\">
        {{ form_label(form.message) }}
              {{ form_widget(form.message, { 'attr': {'rows': 10, 'cols': 100} }) }}
        {{ form_errors(form.message) }}


<div class=\"g-recaptcha\" data-sitekey=\"6LeAHCYqAAAAAJMDD6tSbC0EFLr8YtWXR40ADpdh\" data-callback=\"onSubmit\" data-action=\"submit\"></div>
    </div>





{{ form_end(form) }}

</div>
{% endblock %}

{% block javascripts %}
{{ parent() }}
  <script>
   function onSubmit(token) {
     if (token) {
       // Le ReCaptcha est validé, soumettre le formulaire
       console.log(\"ReCaptcha validé. Envoi du formulaire...\");
       document.getElementById(\"demo-form\").submit();
     } else {
       // Le ReCaptcha n'est pas validé, afficher un message d'erreur
       console.log(\"ReCaptcha non validé. Affichage du message d'erreur.\");
       var errorMessage = document.createElement('p');
       errorMessage.textContent = \"Veuillez cocher la case 'Je ne suis pas un robot' pour vérifier que vous n'êtes pas un robot.\";
       errorMessage.style.color = 'red';
       document.getElementById(\"demo-form\").appendChild(errorMessage);
     }
   }

   // Empêcher la soumission du formulaire si le ReCaptcha n'est pas validé
   document.getElementById(\"contact_envoyer\").addEventListener(\"click\", function(event) {
     var token = grecaptcha.getResponse();
     if (!token) {
       // Le ReCaptcha n'est pas validé, annuler la soumission du formulaire
       console.log(\"Le ReCaptcha n'est pas validé. Le formulaire ne sera pas soumis.\");
       event.preventDefault(); // Annuler l'événement de soumission du formulaire
     }
   });
</script>
 <script src=\"https://www.google.com/recaptcha/api.js\">defer</script> 
<head>
  <script src=\"https://www.google.com/recaptcha/enterprise.js?render=6LczGyYqAAAAAOBntKsKmHKwcrsXZXObVn-vBIX-\">defer</script>
  <!-- Your code -->
</head>

 {% endblock %}





", "contact/contact_form.html.twig", "/var/www/symfony/templates/contact/contact_form.html.twig");
    }
}
