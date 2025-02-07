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

/* contact/contact_form.html.twig */
class __TwigTemplate_7aa6bf706c278d554d4e5b71b114f39e extends Template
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
        $this->parent = $this->loadTemplate("base.html.twig", "contact/contact_form.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Hello ContactController!";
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
        yield "
<div class=\"container\">
  ";
        // line 9
        yield "
";
        // line 10
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_start', ["attr" => ["id" => "demo-form"]]);
        yield "

 
 ";
        // line 13
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "objetDuMessage", [], "any", false, false, false, 13), 'row');
        yield "
";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "name", [], "any", false, false, false, 14), 'row');
        yield "
";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "phone", [], "any", false, false, false, 15), 'row');
        yield "
<div style=\"display:none;\">
    ";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "website", [], "any", false, false, false, 17), 'label');
        yield "
    ";
        // line 18
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "website", [], "any", false, false, false, 18), 'widget');
        yield "
</div>
";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "email", [], "any", false, false, false, 20), 'row');
        yield "



 <div class=\"form-group\">
        ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "message", [], "any", false, false, false, 25), 'label');
        yield "
              ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "message", [], "any", false, false, false, 26), 'widget', ["attr" => ["rows" => 10, "cols" => 100]]);
        yield "
        ";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "message", [], "any", false, false, false, 27), 'errors');
        yield "


<div class=\"g-recaptcha\" data-sitekey=\"6LeAHCYqAAAAAJMDD6tSbC0EFLr8YtWXR40ADpdh\" data-callback=\"onSubmit\" data-action=\"submit\"></div>
    </div>





";
        // line 37
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock(($context["form"] ?? null), 'form_end');
        yield "

</div>
";
        yield from [];
    }

    // line 42
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 43
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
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
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "contact/contact_form.html.twig";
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
        return array (  151 => 43,  144 => 42,  135 => 37,  122 => 27,  118 => 26,  114 => 25,  106 => 20,  101 => 18,  97 => 17,  92 => 15,  88 => 14,  84 => 13,  78 => 10,  75 => 9,  71 => 6,  64 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "contact/contact_form.html.twig", "/var/www/symfony/templates/contact/contact_form.html.twig");
    }
}
